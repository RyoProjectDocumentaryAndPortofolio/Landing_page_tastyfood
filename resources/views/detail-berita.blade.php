@extends('layout')

@section('title', $berita->judul . ' - Tasty Food')
@section('judul', 'Berita')

@section('content')
    <section class="berita-detail" style="padding: 80px 0;">
        <div class="container" style="max-width: 800px;">
            <!-- Judul & Tanggal -->
            <h1 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; margin-bottom: 10px; text-transform: uppercase; color: #222;">
                {{ $berita->judul }}
            </h1>
            <p style="color: #888; font-size: 14px; margin-bottom: 30px;">
                Dipublikasikan pada {{ $berita->created_at->format('d F Y') }}
            </p>

            <!-- Gambar -->
            <img src="{{ asset('images/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="width: 100%; height: auto; border-radius: 12px; margin-bottom: 30px;">

            <!-- Isi Berita -->
            <div style="font-size: 16px; line-height: 1.8; color: #444; text-align: justify;">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <!-- Tombol Kembali -->
            <div style="margin-top: 50px;">
                <a href="{{ route('berita') }}" class="btn" style="background: #000; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 6px;">&larr; Kembali ke Berita</a>
            </div>
        </div>
    </section>
@endsection