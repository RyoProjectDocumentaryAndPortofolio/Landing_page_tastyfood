@extends('admin.layout')

@section('title', 'Edit Galeri')
@section('menu-image', 'active')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.galeri.index') }}" style="text-decoration: none; color: #666;">&larr; Kembali ke Daftar</a>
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
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Makanan</label>
            <input type="text" name="judul" value="{{ $galeri->judul }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Gambar Saat Ini</label>
            @if($galeri->gambar)
                <img src="{{ asset('images/makanan/' . $galeri->gambar) }}" width="150" style="display: block; margin-bottom: 10px; border-radius: 4px;">
            @endif
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Ganti Gambar (Kosongkan jika tidak diganti)</label>
            <input type="file" name="gambar" accept="image/*" style="padding: 5px;">
        </div>
        <button type="submit" style="background: #ff9800; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Update Galeri</button>
    </form>
@endsection