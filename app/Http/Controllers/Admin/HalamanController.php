<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Halaman;
use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function index()
    {
        // Ambil data halaman pertama (karena cuma ada 1 baris data)
        $halaman = Halaman::first();
        
        // Kalau datanya belum ada di database, bikin default kosong
        if (!$halaman) {
            $halaman = new Halaman();
        }

        return view('admin.halaman.index', compact('halaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tentang' => 'required',
            'deskripsi' => 'required',
            'visi' => 'required',
            'misi' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'lokasi' => 'required',
        ]);

        $halaman = Halaman::findOrFail($id);
        $halaman->update($request->all());

        return redirect()->route('admin.halaman.index')->with('success', 'Data halaman berhasil diperbarui!');
    }
}