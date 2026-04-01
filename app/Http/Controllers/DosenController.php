<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\SidangRegistration;
use App\Models\DocumentVerification;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\JadwalSidang;

class DosenController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $mahasiswa = \App\Models\User::where('role', 'mahasiswa')
            ->with(['sidangRegistrations'])
            ->orderBy('name')
            ->get();
            
        // Ambil sidang yang perlu dinilai oleh dosen ini
        $sidangPerluDinilai = JadwalSidang::whereHas('sidangRegistration', function($q) {
            $q->where('status', 'disetujui');
        })
        ->where(function($q) use ($user) {
            $q->where('penguji_1', $user->id)
              ->orWhere('penguji_2', $user->id)
              ->orWhere('penguji_3', $user->id);
        })
        ->with(['sidangRegistration.user', 'sidangRegistration.penilaianSidang'])
        ->orderBy('tanggal', 'desc')
        ->get();
            
        $announcements = Announcement::where('is_active', true)
            ->where('file_path', '!=', null)
            ->where('created_at', '>=', now()->subWeeks(2))
            ->orderBy('created_at', 'desc')
            ->get();
            
        $jadwalFiles = \App\Models\JadwalFile::where('created_at', '>=', now()->subWeeks(2))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        return view('dosen.dashboard', compact('user', 'mahasiswa', 'announcements', 'notifications', 'jadwalFiles', 'sidangPerluDinilai'));
    }
    
    public function detailMahasiswa($id)
    {
        $mahasiswa = \App\Models\User::with(['sidangRegistrations.documentVerifications'])
            ->findOrFail($id);
            
        $kpData = $mahasiswa->sidangRegistrations->where('jenis_sidang', 'kerja_praktik')->first();
        $proposalData = $mahasiswa->sidangRegistrations->where('jenis_sidang', 'proposal')->first();
        $skripsiData = $mahasiswa->sidangRegistrations->where('jenis_sidang', 'skripsi')->first();
        
        return view('dosen.detail-mahasiswa', compact('mahasiswa', 'kpData', 'proposalData', 'skripsiData'));
    }
    
    public function profileEdit()
    {
        return view('dosen.profile-edit');
    }
    
    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'no_hp' => 'nullable|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp
        ];
        
        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
            }
            
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return redirect()->route('dosen.profile.edit')->with('success', 'Profil berhasil diupdate!');
    }
    
    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
}