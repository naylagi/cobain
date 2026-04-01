<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JadwalFile;
use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;

class DeleteJadwalFiles extends Command
{
    protected $signature = 'delete:jadwal-files';
    protected $description = 'Delete all jadwal files';

    public function handle()
    {
        $jadwalFiles = JadwalFile::all();
        
        foreach ($jadwalFiles as $jadwal) {
            // Delete file from storage
            if (Storage::disk('public')->exists($jadwal->file_path)) {
                Storage::disk('public')->delete($jadwal->file_path);
            }
            
            // Delete related announcement
            Announcement::where('file_path', $jadwal->file_path)->delete();
        }
        
        // Delete all jadwal file records
        $deleted = JadwalFile::count();
        JadwalFile::truncate();
        
        $this->info("Deleted {$deleted} jadwal files and related announcements");
    }
}