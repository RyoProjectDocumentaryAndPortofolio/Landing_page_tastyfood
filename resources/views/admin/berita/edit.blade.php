@extends('admin.layout')

@section('title', 'Edit Berita')
@section('menu-berita', 'active')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.berita.index') }}" style="text-decoration: none; color: #666;">&larr; Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Wajib pakai ini buat proses update di Laravel -->
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Berita</label>
            <input type="text" name="judul" value="{{ $berita->judul }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Isi Berita</label>
            <textarea name="isi" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; height: 150px;">{{ $berita->isi }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Gambar Saat Ini</label>
            <img src="{{ asset('images/berita/' . $berita->gambar) }}" width="150" style="display: block; margin-bottom: 10px;">
            
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
            <input type="file" name="gambar" accept="image/*" style="padding: 5px;">
        </div>

        <button type="submit" style="background: #ff9800; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Update Berita</button>
    </form>
@endsection