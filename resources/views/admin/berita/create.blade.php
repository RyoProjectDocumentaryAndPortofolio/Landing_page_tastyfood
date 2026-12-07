@extends('admin.layout')

@section('title', 'tambah berita')
@section('menu-berita', 'active')

@section('content')
<div style="margin-bottom: 20px;">
      <a href="{{ route('admin.berita.index') }}" style="text-decoration: none; color: #666;">&larr; Kembali ke Daftar</a>
</div>

    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

          <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Berita</label>
            <input type="text" name="judul" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Isi Berita</label>
            <textarea name="isi" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; height: 150px;"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Gambar Berita (JPG/PNG)</label>
            <input type="file" name="gambar" accept="image/*" required style="padding: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Status Berita</label>
            <select name="status" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="draft" {{ (isset($berita) && $berita->status == 'draft') ? 'selected' : '' }}>Draft (Simpan Dulu)</option>
                <option value="rilis" {{ (isset($berita) && $berita->status == 'rilis') ? 'selected' : '' }}>Rilis (Tampilkan di Web)</option>
            </select>
        </div>

        <button type="submit" style="background: #ff9800; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Berita</button>
    </form>
@endsection