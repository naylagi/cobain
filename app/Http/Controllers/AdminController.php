<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidangRegistration;
use App\Models\JadwalSidang;
use App\Models\Notification;
use App\Models\DocumentVerification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $registrations = SidangRegistration::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $totalRegistrations = $registrations->count();
        $pendingAdmin = $registrations->where('status', 'menunggu')->count();
        $approvedAdmin = $registrations->where('status', 'diterima')->count();
        
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        $dosenList = \App\Models\User::where('role', 'dosen')->get();
        
        return view('admin.dashboard', compact('registrations', 'totalRegistrations', 'pendingAdmin', 'approvedAdmin', 'notifications', 'dosenList'));
    }

    public function profileEdit()
    {
        return view('admin.profile-edit');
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
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        // Handle password change
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
            }
            
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil berhasil diupdate!');
    }

    public function mahasiswa()
    {
        return view('admin.mahasiswa');
    }

    public function verifikasi()
    {
        $registrations = SidangRegistration::with(['user', 'jadwal'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.verifikasi', compact('registrations'));
    }

    public function verifikasiUpdate(Request $request, $id)
    {
        $registration = SidangRegistration::findOrFail($id);
        
        // Update status langsung tanpa workflow bertingkat
        $registration->update([
            'status' => $request->status == 'approved' ? 'diterima' : 'ditolak',
            'admin_notes' => $request->keterangan,
            'admin_reviewed_at' => now()
        ]);

        // Create notification for student only
        $title = $request->status == 'approved' ? 'Pendaftaran Disetujui' : 'Pendaftaran Ditolak';
        $message = $request->status == 'approved' 
            ? 'Pendaftaran Anda telah disetujui admin. Silakan tunggu jadwal sidang.' 
            : 'Pendaftaran Anda ditolak oleh admin. ' . ($request->keterangan ?? '');
        $type = $request->status == 'approved' ? 'success' : 'danger';
        
        Notification::create([
            'user_id' => $registration->user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate!');
    }

    public function jadwal()
    {
        return view('admin.jadwal');
    }

    public function jadwalCreate($id)
    {
        $registration = SidangRegistration::with('user')->findOrFail($id);
        return view('admin.jadwal-create', compact('registration'));
    }

    public function jadwalStore(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required',
            'ruang' => 'required|string|max:255'
        ]);

        $jadwal = JadwalSidang::create([
            'sidang_registration_id' => $id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'ruang' => $request->ruang
        ]);
        
        $registration = SidangRegistration::with('user')->findOrFail($id);
        
        // Create notification for student
        Notification::create([
            'user_id' => $registration->user_id,
            'title' => 'Jadwal Sidang Dibuat',
            'message' => 'Jadwal sidang Anda telah dibuat: ' . date('Y-m-d', strtotime($request->tanggal)) . ' pukul ' . $request->jam . ' di ' . $request->ruang,
            'type' => 'success'
        ]);
        
        // Create notification for dosen
        $dosenUsers = \App\Models\User::where('role', 'dosen')->get();
        foreach ($dosenUsers as $dosen) {
            Notification::create([
                'user_id' => $dosen->id,
                'title' => 'Jadwal Sidang Dikirim',
                'message' => 'Jadwal sidang dikirim oleh admin untuk mahasiswa: ' . $registration->user->name,
                'type' => 'info'
            ]);
        }

        return redirect()->route('admin.verifikasi')->with('success', 'Jadwal berhasil dibuat!');
    }

    public function reviewDokumen()
    {
        $documents = DocumentVerification::with(['sidangRegistration.user'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Check if it's an AJAX request
        if (request()->ajax()) {
            return view('admin.partials.dokumen-list', compact('documents'))->render();
        }
            
        return view('admin.review-dokumen', compact('documents'));
    }
    
    public function updateDocumentStatus(Request $request, $id)
    {
        $document = DocumentVerification::findOrFail($id);
        
        $document->update([
            'status' => $request->status,
            'admin_notes' => $request->notes,
            'verified_by' => auth()->id(),
            'verified_at' => now()
        ]);
        
        return response()->json(['success' => true]);
    }
    
    public function detailDokumen($id)
    {
        $registration = SidangRegistration::with(['user', 'documentVerifications'])->findOrFail($id);
        
        return view('admin.detail-dokumen', compact('registration'));
    }
    
    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
    
    public function createUser(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mahasiswa,dosen,admin',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nim' => 'required_if:role,mahasiswa|unique:users,nim',
            'nip' => 'required_if:role,dosen|required_if:role,admin|unique:users,nip',
            'fakultas' => 'required_if:role,dosen|in:IF,SI'
        ]);
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ];
        
        if ($request->role == 'mahasiswa') {
            $data['nim'] = $request->nim;
        } elseif ($request->role == 'dosen') {
            $data['nip'] = $request->nip;
            $data['fakultas'] = $request->fakultas;
        } elseif ($request->role == 'admin') {
            $data['nip'] = $request->nip;
        }
        
        \App\Models\User::create($data);
        
        return redirect()->back()->with('success', ucfirst($request->role) . ' berhasil ditambahkan!');
    }
    
    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Prevent deleting current admin
        if ($user->id == auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri']);
        }
        
        $user->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function uploadJadwal(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'jadwal_file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif,bmp,tiff|max:10240'
        ]);
        
        $file = $request->file('jadwal_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('jadwal', $fileName, 'public');
        
        \App\Models\JadwalFile::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $file->getSize(),
            'uploaded_by' => auth()->id()
        ]);
        
        // Create announcement for all mahasiswa
        $content = $request->description ? $request->description . ' - File: ' . $fileName : 'File jadwal: ' . $fileName;
        \App\Models\Announcement::create([
            'title' => $request->title,
            'content' => $content,
            'file_path' => $filePath,
            'is_active' => true,
            'created_by' => auth()->id()
        ]);
        
        // Create notifications for all mahasiswa and dosen
        $mahasiswaUsers = \App\Models\User::where('role', 'mahasiswa')->get();
        foreach ($mahasiswaUsers as $mahasiswa) {
            Notification::create([
                'user_id' => $mahasiswa->id,
                'title' => 'Jadwal Sidang Tersedia',
                'message' => 'Jadwal sidang terbaru telah dipublikasikan. Silakan cek jadwal Anda: ' . $request->title,
                'type' => 'info'
            ]);
        }
        
        $dosenUsers = \App\Models\User::where('role', 'dosen')->get();
        foreach ($dosenUsers as $dosen) {
            Notification::create([
                'user_id' => $dosen->id,
                'title' => 'Jadwal Sidang Dikirim',
                'message' => 'Jadwal sidang dikirim oleh admin: ' . $request->title,
                'type' => 'info'
            ]);
        }
        
        return redirect()->back()->with('success', 'Jadwal berhasil diupload dan dipublikasikan sebagai pengumuman!');
    }
    
    public function deleteJadwal($id)
    {
        try {
            $jadwal = \App\Models\JadwalFile::findOrFail($id);
            
            // Delete file from storage
            if (\Storage::disk('public')->exists($jadwal->file_path)) {
                \Storage::disk('public')->delete($jadwal->file_path);
            }
            
            // Delete related announcement
            \App\Models\Announcement::where('file_path', $jadwal->file_path)->delete();
            
            // Delete jadwal record
            $jadwal->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function laporan()
    {
        $registrations = SidangRegistration::with(['user', 'jadwal'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $stats = [
            'total' => $registrations->count(),
            'menunggu' => $registrations->where('status', 'menunggu')->count(),
            'diterima' => $registrations->where('status', 'diterima')->count(),
            'ditolak' => $registrations->where('status', 'ditolak')->count(),
            'kp' => $registrations->where('jenis_sidang', 'kp')->count(),
            'proposal' => $registrations->where('jenis_sidang', 'proposal')->count(),
            'skripsi' => $registrations->where('jenis_sidang', 'skripsi')->count()
        ];
            
        return view('admin.laporan', compact('registrations', 'stats'));
    }
    
    public function jadwalIndividual(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'ruang' => 'required|string|max:255',
            'dosen_pembimbing' => 'nullable|string|max:255'
        ]);
        
        $mahasiswa = \App\Models\User::findOrFail($request->mahasiswa_id);
        
        // Create individual schedule record
        \App\Models\JadwalIndividual::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'ruang' => $request->ruang,
            'dosen_pembimbing' => $request->dosen_pembimbing,
            'created_by' => auth()->id()
        ]);
        
        // Create notification for student
        Notification::create([
            'user_id' => $request->mahasiswa_id,
            'title' => 'Jadwal Sidang Pribadi',
            'message' => 'Jadwal sidang Anda: ' . date('d M Y', strtotime($request->tanggal)) . ' pukul ' . $request->jam . ' di ' . $request->ruang,
            'type' => 'success'
        ]);
        
        // Create notification for dosen
        $dosenUsers = \App\Models\User::where('role', 'dosen')->get();
        foreach ($dosenUsers as $dosen) {
            Notification::create([
                'user_id' => $dosen->id,
                'title' => 'Jadwal Sidang Dikirim',
                'message' => 'Jadwal sidang dikirim oleh admin untuk mahasiswa: ' . $mahasiswa->name,
                'type' => 'info'
            ]);
        }
        
        return redirect()->back()->with('success', 'Jadwal individual berhasil dibuat untuk ' . $mahasiswa->name);
    }
    
    public function deleteJadwalIndividual($id)
    {
        try {
            $jadwal = \App\Models\JadwalIndividual::findOrFail($id);
            $jadwal->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function laporanPdf(Request $request)
    {
        $registrations = SidangRegistration::with(['user', 'jadwal'])
            ->when($request->jenis_sidang, function($query, $jenis) {
                return $query->where('jenis_sidang', $jenis);
            })
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->get();
            
        $stats = [
            'total' => $registrations->count(),
            'menunggu' => $registrations->where('status', 'menunggu')->count(),
            'diterima' => $registrations->where('status', 'diterima')->count(),
            'ditolak' => $registrations->where('status', 'ditolak')->count(),
            'kp' => $registrations->where('jenis_sidang', 'kp')->count(),
            'proposal' => $registrations->where('jenis_sidang', 'proposal')->count(),
            'skripsi' => $registrations->where('jenis_sidang', 'skripsi')->count()
        ];
        
        return view('admin.laporan-pdf', compact('registrations', 'stats'));
    }
}