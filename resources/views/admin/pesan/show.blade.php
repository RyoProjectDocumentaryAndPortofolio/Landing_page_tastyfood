@extends('admin.layout')

@section('title', 'Detail Pesan')
@section('menu-pesan', 'active')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.pesan.index') }}" style="text-decoration: none; color: #666;">&larr; Kembali ke Daftar Pesan</a>
    </div>

    <div class="pesan-detail">
        <h2>{{ $pesan->subject }}</h2>
        <div class="pesan-meta">
            <p><strong>Nama:</strong> {{ $pesan->name }}</p>
            <p><strong>Email:</strong> {{ $pesan->email }}</p>
            <p><strong>Tanggal:</strong> {{ $pesan->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="pesan-body">
            <p>{{ $pesan->message }}</p>
        </div>
    </div>
@endsection