<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidangRegistration;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\RequirementFile;
use App\Models\DocumentVerification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use PDF;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $registrations = SidangRegistration::with('jadwal')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        $announcements = Announcement::where('is_active', true)
            ->where('created_at', '>=', now()->subWeeks(2))
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        $jadwalIndividual = \App\Models\JadwalIndividual::where('mahasiswa_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->first();
            
        $jadwalFiles = \App\Models\JadwalFile::where('created_at', '>=', now()->subWeeks(2))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $kpRegistration = $registrations->where('jenis_sidang', 'kerja_praktik')->first();
        $proposalRegistration = $registrations->where('jenis_sidang', 'proposal')->first();
        $skripsiRegistration = $registrations->where('jenis_sidang', 'skripsi')->first();
        
        // Get document verifications for registrations if exists
        $kpDocuments = $kpRegistration ? DocumentVerification::where('sidang_registration_id', $kpRegistration->id)->get() : collect();
        $proposalDocuments = $proposalRegistration ? DocumentVerification::where('sidang_registration_id', $proposalRegistration->id)->get() : collect();
        $skripsiDocuments = $skripsiRegistration ? DocumentVerification::where('sidang_registration_id', $skripsiRegistration->id)->get() : collect();
        
        $kpStatus = $kpRegistration ? $this->getWorkflowStatus($kpRegistration) : 'Belum Daftar';
        $proposalStatus = $proposalRegistration ? $this->getWorkflowStatus($proposalRegistration) : 'Belum Daftar';
        $skripsiStatus = $skripsiRegistration ? $this->getWorkflowStatus($skripsiRegistration) : 'Belum Daftar';
        
        $latestRegistration = $registrations->first();
        $canRegister = !$latestRegistration || $latestRegistration->status != 'menunggu';
        $jadwalSidang = $latestRegistration && $latestRegistration->status == 'diterima' ? $latestRegistration->jadwal : null;
        
        return view('mahasiswa.dashboard', compact(
            'registrations', 'announcements', 'notifications', 'latestRegistration', 'canRegister', 'jadwalSidang',
            'kpRegistration', 'proposalRegistration', 'skripsiRegistration', 'kpDocuments', 'proposalDocuments', 'skripsiDocuments',
            'kpStatus', 'proposalStatus', 'skripsiStatus', 'jadwalFiles', 'jadwalIndividual'
        ));
    }

    public function profileEdit()
    {
        return view('mahasiswa.profile-edit');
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

        return redirect()->route('mahasiswa.profile.edit')->with('success', 'Profil berhasil diupdate!');
    }

    public function register()
    {
        return view('mahasiswa.register');
    }

    public function registerStore(Request $request)
    {
        try {
            $request->validate([
                'jenis_sidang' => 'required|in:kerja_praktik,proposal,skripsi',
                'judul' => 'required|string|max:255',
                'dokumen' => 'required|file|mimes:pdf,doc,docx,wps,jpg,jpeg,png,gif,bmp,tiff|max:5120'
            ]);

            // Cek apakah mahasiswa sudah pernah daftar untuk jenis sidang ini
            $existingRegistration = SidangRegistration::where('user_id', Auth::id())
                ->where('jenis_sidang', $request->jenis_sidang)
                ->first();

            if ($existingRegistration) {
                return redirect()->back()->withErrors([
                    'jenis_sidang' => 'Anda sudah pernah mendaftar untuk ' . ucwords(str_replace('_', ' ', $request->jenis_sidang))
                ])->withInput();
            }
            
            // Ambil dosen pembimbing dari user
            $dosenPembimbing = Auth::user()->dosenPembimbing;
            if (!$dosenPembimbing) {
                return redirect()->back()->with('error', 'Anda belum memiliki dosen pembimbing. Hubungi admin untuk set dosen pembimbing.')->withInput();
            }

            // Upload file
            $filePath = $request->file('dokumen')->store('persyaratan', 'public');

            $data = [
                'user_id' => Auth::id(),
                'jenis_sidang' => $request->jenis_sidang,
                'judul' => $request->judul,
                'dosen_pembimbing' => $dosenPembimbing->name,
                'file_persyaratan' => $filePath,
                'status' => 'menunggu'
            ];

            // Add specific fields based on jenis_sidang
            if ($request->jenis_sidang == 'kerja_praktik') {
                $data['tempat_kp'] = $request->tempat_kp;
                $data['durasi'] = $request->durasi;
            } elseif ($request->jenis_sidang == 'proposal') {
                $data['bidang_penelitian'] = $request->bidang_penelitian;
            } elseif ($request->jenis_sidang == 'skripsi') {
                $data['dosen_pembimbing_2'] = $request->dosen_pembimbing_2;
                $data['progress'] = $request->progress;
            }

            SidangRegistration::create($data);

            return redirect()->route('mahasiswa.dashboard')->with('success', 'Pendaftaran berhasil dikirim!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }
    
    private function getWorkflowStatus($registration)
    {
        if ($registration->admin_status == 'pending') {
            return 'Review Admin';
        } elseif ($registration->admin_status == 'rejected') {
            return 'Ditolak Admin';
        } elseif ($registration->pembimbing_status == 'pending') {
            return 'Review Pembimbing';
        } elseif ($registration->pembimbing_status == 'rejected') {
            return 'Ditolak Pembimbing';
        } elseif ($registration->status == 'diterima') {
            return 'Disetujui';
        }
        return ucfirst($registration->status);
    }

    public function bukti($id)
    {
        $registration = SidangRegistration::where('user_id', Auth::id())->findOrFail($id);
        
        $data = [
            'registration' => $registration,
            'user' => Auth::user()
        ];
        
        return view('mahasiswa.bukti', $data);
    }

    public function upload(Request $request)
    {
        $jenis_sidang = $request->get('jenis', 'kerja_praktik');
        return view('mahasiswa.upload-requirements', compact('jenis_sidang'));
    }
    
    public function uploadStore(Request $request)
    {
        try {
            $jenis_sidang = $request->jenis_sidang;
            
            // Validate file uploads with multiple formats
            $fileValidation = [];
            if ($jenis_sidang == 'kerja_praktik') {
                $files = ['laporan_kp', 'surat_selesai_kp', 'logbook_kp', 'penilaian_pembimbing', 'surat_keaslian', 'sertifikat_kp'];
            } else {
                $files = ['draft_proposal', 'persetujuan_pembimbing', 'transkrip_nilai', 'krs_semester', 'surat_keaslian', 'form_judul', 'bukti_konsultasi'];
            }
            
            foreach ($files as $fileField) {
                $fileValidation[$fileField] = 'nullable|file|mimes:pdf,doc,docx,wps,jpg,jpeg,png,gif,bmp,tiff|max:102400';
            }
            
            $request->validate($fileValidation);
            
            // Debug log
            \Log::info('Upload attempt', [
                'jenis_sidang' => $jenis_sidang,
                'user_id' => auth()->id(),
                'files' => array_keys($request->allFiles())
            ]);
            
            $registration = SidangRegistration::where('user_id', auth()->id())
                ->where('jenis_sidang', $jenis_sidang)
                ->first();

            if (!$registration) {
                return redirect()->back()->with('error', 'Registrasi tidak ditemukan.');
            }

            // Delete existing requirement files for reupload
            RequirementFile::where('sidang_registration_id', $registration->id)->delete();

            // Upload files
            if ($jenis_sidang == 'kerja_praktik') {
                $files = ['laporan_kp', 'surat_selesai_kp', 'logbook_kp', 'penilaian_pembimbing', 'surat_keaslian', 'sertifikat_kp'];
            } else {
                $files = ['draft_proposal', 'persetujuan_pembimbing', 'transkrip_nilai', 'krs_semester', 'surat_keaslian', 'form_judul', 'bukti_konsultasi'];
            }

            $uploadCount = 0;
            foreach ($files as $fileField) {
                if ($request->hasFile($fileField)) {
                    $file = $request->file($fileField);
                    $fileName = time() . '_' . $fileField . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('requirements', $fileName, 'public');
                    
                    $created = RequirementFile::create([
                        'sidang_registration_id' => $registration->id,
                        'file_type' => $fileField,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'status' => 'pending'
                    ]);
                    
                    \Log::info('File uploaded', ['file' => $fileName, 'created' => $created->id]);
                    $uploadCount++;
                }
            }

            if ($uploadCount > 0) {
                return redirect()->route('mahasiswa.dashboard')
                    ->with('success', "Berhasil upload {$uploadCount} file. Menunggu verifikasi admin.");
            } else {
                return redirect()->back()->with('error', 'Tidak ada file yang diupload.');
            }
        } catch (\Exception $e) {
            \Log::error('Upload error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat upload: ' . $e->getMessage());
        }
    }

    public function status()
    {
        $registrations = SidangRegistration::with('jadwal')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('mahasiswa.status', compact('registrations'));
    }
    
    public function checkNotifications()
    {
        $lastCheck = session('last_notification_check', now()->subMinutes(1));
        
        $hasNew = Notification::where('user_id', Auth::id())
            ->where('created_at', '>', $lastCheck)
            ->exists();
            
        session(['last_notification_check' => now()]);
        
        return response()->json(['hasNew' => $hasNew]);
    }
    
    public function daftarUlang($jenis)
    {
        try {
            // Map jenis parameter to database value
            $jenisMapping = [
                'kp' => 'kerja_praktik',
                'proposal' => 'proposal', 
                'skripsi' => 'skripsi'
            ];
            
            $jenisDb = $jenisMapping[$jenis] ?? $jenis;
            
            $registration = SidangRegistration::where('user_id', auth()->id())
                ->where('jenis_sidang', $jenisDb)
                ->where('status', 'ditolak')
                ->first();
                
            if ($registration) {
                // Delete related documents
                DocumentVerification::where('sidang_registration_id', $registration->id)->delete();
                
                // Delete registration
                $registration->delete();
                
                return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
            }
            
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan atau belum ditolak']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
    
    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
}