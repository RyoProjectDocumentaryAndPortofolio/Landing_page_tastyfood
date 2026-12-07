<?php

namespace App\Http\Controllers;

use App\Models\berita;
use App\Models\Galeri;
use App\Models\Halaman;
use App\Models\Pesan;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // 1. Halaman Home
    public function home()
    {
        $beritaUtama = berita::latest()->where('status', 'rilis')->first();
        $beritaList = berita::latest()->where('status', 'rilis')->skip(1)->take(4)->get();
        $galeri = Galeri::latest()->take(6)->get();
        $halaman = Halaman::first();

        return view('home', compact('beritaUtama', 'beritaList', 'galeri', 'halaman'));
    }

    // 2. Halaman Tentang
    public function tentang()
    {
        $halaman = Halaman::first();
        return view('tentang', compact('halaman'));
    }

    // 3. Halaman Berita
    public function berita()
    {
        $beritaUtama = berita::latest()->where('status', 'rilis')->first();
        $beritaList = berita::latest()->where('status', 'rilis')->skip(1)->take(8)->get();
        
        return view('berita', compact('beritaUtama', 'beritaList'));
    }

    // 4. Halaman Galeri
    public function galeri()
    {
        $galeriList = Galeri::latest()->get();
        return view('galery', compact('galeriList'));
    }

    // 5. Halaman Kontak
    public function kontak()
    {
        $halaman = Halaman::first();
        return view('kontak', compact('halaman'));
    }

    // 6. Proses Kirim Pesan dari Form Kontak
    public function kirimPesan(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Pesan::create([
            'subject' => $request->subject,
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return back()->with('sukses', 'Pesan berhasil dikirim!');
    }
        // 7. Halaman Detail Berita (pakai slug)
    public function detailBerita($slug)
    {
        // Cari berita berdasarkan slug, dan pastikan statusnya 'rilis'
        $berita = berita::where('slug', $slug)->where('status', 'rilis')->firstOrFail();
        
        return view('detail-berita', compact('berita'));
    }
}