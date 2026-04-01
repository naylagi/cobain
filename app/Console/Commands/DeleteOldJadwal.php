<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JadwalFile;
use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;

class DeleteOldJadwal extends Command
{
    protected $signature = 'delete:old-jadwal';
    protected $description = 'Delete old jadwal files and announcements';

    public function handle()
    {
        // Delete specific jadwal files
        $filesToDelete = [
            'jadwal/1769568678_jadwal sidang.jpeg',
            'jadwal/1769399563_jadwal sidang.jpeg'
        ];
        
        foreach ($filesToDelete as $filePath) {
            // Delete from storage
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
                $this->info("Deleted file: {$filePath}");
            }
            
            // Delete from jadwal_files table
            JadwalFile::where('file_path', $filePath)->delete();
            
            // Delete from announcements table
            Announcement::where('file_path', $filePath)->delete();
        }
        
        // Also delete announcements with those titles
        Announcement::whereIn('title', ['sidang', 'sczxcz'])->delete();
        
        $this->info("Deleted old jadwal files and announcements");
    }
}