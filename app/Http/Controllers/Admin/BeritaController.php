<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(){
        $beritas =  Berita::latest()->get();
        return view('admin.berita.index', compact('beritas'));

    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'required|image|mimes:jpeg, png, jpg|max:5120',
        ]);

          $nama_gambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/berita'), $nama_gambar);
        }

               berita::create([
            'judul' => $request->judul,
            'slug' => \Str::slug($request->judul), // Otomatis bikin slug dari judul
            'isi' => $request->isi,
            'status' => $request->status, // 'draft' atau 'rilis'
            'gambar' => $nama_gambar,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'berita berhasil nambah salam ganteng');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    // Proses update
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // nullable = boleh kosong
        ]);

        $berita = Berita::findOrFail($id);
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && file_exists(public_path('images/berita/' . $berita->gambar))) {
                unlink(public_path('images/berita/' . $berita->gambar));
            }

            $file = $request->file('gambar');
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/berita'), $nama_gambar);
            $berita->gambar = $nama_gambar;
        }

        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul); // Update slug juga
        $berita->isi = $request->isi;
        $berita->status = $request->status;
        $berita->save();
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate!');
    }

    // Proses hapus
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        
        if ($berita->gambar && file_exists(public_path('images/berita/' . $berita->gambar))) {
            unlink(public_path('images/berita/' . $berita->gambar));
        }

        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}
