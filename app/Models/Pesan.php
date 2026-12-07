<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject',
        'name',
        'email',
        'message',
        'is_read',
    ];

    // Fungsi buat ngitung pesan yang belum dibaca
    public static function unreadCount()
    {
        return self::where('is_read', false)->count();
    }
}