@extends('admin.layout')

@section('title', 'Pesan Masuk')
@section('menu-pesan', 'active')

@section('content')
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="pesan-list">
        @forelse ($pesans as $pesan)
            <div class="pesan-item {{ $pesan->is_read ? 'sudah-dibaca' : 'belum-dibaca' }}">
                <div class="pesan-info">
                    <div class="pesan-subject">
                        <h3>{{ $pesan->subject }}</h3>
                        @if(!$pesan->is_read)
                            <span class="badge-baru">Baru</span>
                        @endif
                    </div>
                    <p class="pesan-pengirim">Dari: <strong>{{ $pesan->name }}</strong> ({{ $pesan->email }})</p>
                    <p class="pesan-preview">{{ Str::limit($pesan->message, 100) }}</p>
                </div>
                <div class="pesan-aksi">
                    <a href="{{ route('admin.pesan.show', $pesan->id) }}" class="btn-lihat">Lihat</a>
                    <form action="{{ route('admin.pesan.destroy', $pesan->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus pesan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: #888;">
                Belum ada pesan masuk.
            </div>
        @endforelse
    </div>
@endsection