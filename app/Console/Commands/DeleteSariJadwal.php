<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JadwalSidang;

class DeleteSariJadwal extends Command
{
    protected $signature = 'delete:sari-jadwal';
    protected $description = 'Delete Sari Dewi old jadwal';

    public function handle()
    {
        $deleted = JadwalSidang::whereHas('sidangRegistration', function($q) {
            $q->whereHas('user', function($u) {
                $u->where('name', 'Sari Dewi');
            });
        })->delete();
        
        $this->info("Deleted {$deleted} jadwal records for Sari Dewi");
    }
}