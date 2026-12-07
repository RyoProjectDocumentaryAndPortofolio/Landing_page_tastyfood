<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\berita;
use App\Models\Galeri;
use App\Models\User;
use App\Models\Pesan;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data buat kotak statistik
        $totalBerita = berita::count();
        $totalGaleri = Galeri::count();
        $totalUser = User::count();

        // Hitung pesan yang belum dibaca buat badge di sidebar
        $unreadPesan = Pesan::unreadCount();

        return view('admin.dashboard', compact('totalBerita', 'totalGaleri', 'totalUser', 'unreadPesan'));
    }
}