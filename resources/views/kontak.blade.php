@extends('layout')

@section('title', 'Kontak Kami - Tasty Food')
@section('judul', 'Kontak Kami')

@section('content')

    <!-- FORM KONTAK -->
    <section class="kontak-form">
        <div class="container">
            <h2 class="section-title section-title--kiri">Kontak Kami</h2>

            @if (session('sukses'))
                <p class="alert alert--sukses">{{ session('sukses') }}</p>
            @endif

            <form action="{{ route('kontak.kirim') }}" method="POST">
                @csrf
                <div class="kontak-form__grid">
                    <div class="kontak-form__kiri">
                        <input type="text"  name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
                        <input type="text"  name="name"    placeholder="Name"    value="{{ old('name') }}" required>
                        <input type="email" name="email"   placeholder="Email"   value="{{ old('email') }}" required>
                    </div>
                    <textarea name="message" placeholder="Message" required>{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="kontak-form__kirim">Kirim</button>
            </form>
        </div>
    </section>

    <!-- INFO KONTAK (Dari Database) -->
    <section class="kontak-info">
        <div class="container kontak-info__grid">
            <div class="kontak-info__item">
                <span class="kontak-info__ikon"><i class="fa-solid fa-envelope"></i></span>
                <h3>Email</h3>
                <a href="mailto:{{ $halaman->email ?? '' }}">{{ $halaman->email ?? '-' }}</a>
            </div>
            <div class="kontak-info__item">
                <span class="kontak-info__ikon"><i class="fa-solid fa-phone"></i></span>
                <h3>Phone</h3>
                <a href="tel:{{ $halaman->phone ?? '' }}">{{ $halaman->phone ?? '-' }}</a>
            </div>
            <div class="kontak-info__item">
                <span class="kontak-info__ikon"><i class="fa-solid fa-location-dot"></i></span>
                <h3>Location</h3>
                <a href="https://www.google.com/maps/search/{{ urlencode($halaman->lokasi ?? '') }}" target="_blank">{{ $halaman->lokasi ?? '-' }}</a>
            </div>
        </div>
    </section>

    <!-- PETA -->
    <section class="kontak-peta">
        <div class="container">
            <iframe
                src="https://www.google.com/maps?q={{ urlencode($halaman->lokasi ?? 'Bandung') }}&output=embed"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Tasty Food"></iframe>
        </div>
    </section>

@endsection