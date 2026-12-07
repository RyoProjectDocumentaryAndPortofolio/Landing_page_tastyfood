<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Halaman extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI
    protected $table = 'halamans'; 

    protected $fillable = [
        'tentang',
        'deskripsi',
        'visi',
        'misi',
        'email',
        'phone',
        'lokasi',
    ];
}