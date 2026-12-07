@extends('layout')

@section('title', 'Berita Kami - Tasty Food')
@section('judul', 'Berita Kami')

@section('content')

    <!-- Berita Utama (Ambil 1 data terbaru) -->
    @if (!empty($beritaUtama))
        <section class="berita-utama">
            <div class="container berita-utama__grid" data-berita-id="{{ $beritaUtama->id }}">
                <img class="berita-utama__img" src="{{ asset('images/berita/' . $beritaUtama->gambar) }}" alt="{{ $beritaUtama->judul }}">
                <div class="berita-utama__teks">
                    <h2 class="berita-utama__judul">{{ $beritaUtama->judul }}</h2>
                    <p>{{ Str::limit($beritaUtama->isi, 500) }}</p>
                    <!-- Sementara arahkan ke /berita dulu -->
                   <a href="{{ route('berita.detail', $beritaUtama->slug) }}" class="btn">Baca Selengkapnya</a>
                </div>
            </div>
        </section>
    @endif

    <!-- Berita Lainnya (Ambil 8 data setelah berita utama) -->
    <section class="berita-lain">
        <div class="container">
            <h2 class="section-title section-title--kiri">Berita Lainnya</h2>

            <div class="berita-lain__grid">
                @forelse (($beritaList ?? []) as $berita)
                    <article class="berita-card" data-berita-id="{{ $berita->id }}">
                        <img class="berita-card__img" src="{{ asset('images/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                        <div class="berita-card__body">
                            <h3 class="berita-card__title">{{ $berita->judul }}</h3>
                            <p class="berita-card__text">{{ Str::limit($berita->isi, 100) }}</p>
                        </div>
                        <div class="berita-card__footer">
                          <a href="{{ route('berita.detail', $berita->slug) }}" class="berita-card__link">Baca selengkapnya</a>
                            <i class="fa-solid fa-ellipsis berita-card__more"></i>
                        </div>
                    </article>
                @empty
                    <p class="kosong">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </section>

@endsection