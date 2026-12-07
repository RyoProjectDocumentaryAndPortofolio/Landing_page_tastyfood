@extends('admin.layout')

@section('title', 'Kelola Berita')
@section('menu-berita', 'active')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.berita.create') }}" style="background: #ff9800; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">+ Tambah Berita</a>
    </div>
    
    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #eee; text-align: left;">
                <th style="padding: 10px; border: 1px solid #ddd;">No</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Gambar</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Judul</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($beritas as $index => $berita)
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $index + 1 }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    @if($berita->gambar)
                        <img src="{{ asset('images/berita/' . $berita->gambar) }}" width="80" style="border-radius: 4px;" alt="Gambar">
                    @else
                        <span style="color: #999; font-size: 12px;">No Image</span>
                    @endif
                </td>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $berita->judul }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    <!-- Tombol Edit -->
                    <a href="{{ route('admin.berita.edit', $berita->id) }}" style="color: #007bff; text-decoration: none; font-weight: bold;">Edit</a> 
                    | 
                    <!-- Tombol Hapus (Wajib pakai Form karena method-nya DELETE) -->
                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin mau hapus berita ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; font-weight: bold; font-family: inherit; font-size: inherit;">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 20px;">Belum ada data berita.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection