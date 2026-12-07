@extends('admin.layout')

@section('title', 'Kelola Halaman')
@section('menu-halaman', 'active')

@section('content')
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.halaman.update', $halaman->id ?? 1) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Kolom Kiri -->
            <div>
                <div class="form-group">
                    <label>Judul Halaman Tentang</label>
                    <input type="text" name="tentang" value="{{ $halaman->tentang ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat (Home)</label>
                    <textarea name="deskripsi" rows="3" required>{{ $halaman->deskripsi ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label>Visi</label>
                    <textarea name="visi" rows="4" required>{{ $halaman->visi ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label>Misi</label>
                    <textarea name="misi" rows="4" required>{{ $halaman->misi ?? '' }}</textarea>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $halaman->email ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="phone" value="{{ $halaman->phone ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>Lokasi / Alamat</label>
                    <input type="text" name="lokasi" value="{{ $halaman->lokasi ?? '' }}" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-tambah" style="margin-top: 20px;">Simpan Perubahan</button>
    </form>
@endsection