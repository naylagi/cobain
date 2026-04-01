<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalFile extends Model
{
    protected $fillable = [
        'title',
        'description', 
        'file_path',
        'file_name',
        'file_size',
        'uploaded_by'
    ];
}
