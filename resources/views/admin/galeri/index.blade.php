@extends('admin.layout')

@section('title', 'Kelola Galeri')
@section('menu-image', 'active')

@section('content')
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('admin.galeri.create') }}" class="btn-tambah">+ Tambah Galeri</a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="galeri-grid-admin">
        @forelse ($galeris as $galeri)
            <div class="galeri-card-admin">
                <img src="{{ asset('images/makanan/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}">
                <div class="galeri-card-body">
                    <h3>{{ $galeri->judul }}</h3>
                    <div class="galeri-card-actions">
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn-edit">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #888;">
                Belum ada data galeri.
            </div>
        @endforelse
    </div>
@endsection