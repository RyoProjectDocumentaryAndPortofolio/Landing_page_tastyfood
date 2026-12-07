@extends('admin.layout')

@section('title', 'Tambah Galeri')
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
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Makanan</label>
            <input type="text" name="judul" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Gambar Makanan</label>
            <input type="file" name="gambar" accept="image/*" required style="padding: 5px;">
        </div>
        <button type="submit" style="background: #ff9800; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Galeri</button>
    </form>
@endsection