{{-- resources/views/layout.blade.php
     Layout bersama: HEADER (banner + navbar) dan FOOTER.
     Halaman lain tinggal @extends('layout') lalu isi 3 bagian:
       @section('title')   -> judul tab browser
       @section('judul')   -> tulisan besar di banner
       @section('content') -> isi halaman                                  --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tasty Food')</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/halaman.css') }}">
</head>
<body>

    {{-- =================== HEADER =================== --}}
    <header class="banner" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/header.jpg') }}');">
        <div class="container">
            <nav class="navbar">
                <a href="{{ url('/') }}" class="navbar__logo">TASTY FOOD</a>
                <ul class="navbar__menu">
                    <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ url('/tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a></li>
                    <li><a href="{{ url('/berita') }}" class="{{ request()->is('berita*') ? 'active' : '' }}">Berita</a></li>
                    <li><a href="{{ url('/galeri') }}" class="{{ request()->is('galeri*') ? 'active' : '' }}">Galeri</a></li>
                    <li><a href="{{ url('/kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a></li>
                </ul>
            </nav>

            <h1 class="banner__title">@yield('judul')</h1>
        </div>
    </header>

    {{-- =================== ISI HALAMAN =================== --}}
    <main>
        @yield('content')
    </main>

    {{-- =================== FOOTER =================== --}}
    <footer class="footer">
        <div class="container footer__grid">

            <div class="footer__about">
                <h3 class="footer__brand">Tasty Food</h3>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
                <div class="footer__social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Useful links</h4>
                <ul>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Hewan</a></li>
                    <li><a href="{{ url('/galeri') }}">Galeri</a></li>
                    <li><a href="#">Testimonial</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Privacy</h4>
                <ul>
                    <li><a href="#">Karir</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak Kami</a></li>
                    <li><a href="#">Servis</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__heading">Contact Info</h4>
                <ul class="footer__contact">
                    <li><i class="fa-solid fa-envelope"></i> tastyfood@gmail.com</li>
                    <li><i class="fa-solid fa-phone"></i> +62 812 3456 7890</li>
                    <li><i class="fa-solid fa-location-dot"></i> Kota Bandung, Jawa Barat</li>
                </ul>
            </div>

        </div>

        <p class="footer__copy">Copyright &copy;2023 All rights reserved</p>
    </footer>

    {{-- Tempat script tambahan dari halaman (dipakai galery.blade.php) --}}
    @stack('scripts')
</body>
</html>
