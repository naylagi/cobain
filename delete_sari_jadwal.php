<?php

use Illuminate\Support\Facades\DB;

// Find Sari Dewi's user ID
$sariDewi = DB::table('users')->where('name', 'Sari Dewi')->first();

if ($sariDewi) {
    // Delete jadwal_sidang records for Sari Dewi
    DB::table('jadwal_sidang')
        ->whereIn('sidang_registration_id', function($query) use ($sariDewi) {
            $query->select('id')
                  ->from('sidang_registrations')
                  ->where('user_id', $sariDewi->id);
        })
        ->delete();
    
    echo "Jadwal lama Sari Dewi berhasil dihapus\n";
} else {
    echo "User Sari Dewi tidak ditemukan\n";
}