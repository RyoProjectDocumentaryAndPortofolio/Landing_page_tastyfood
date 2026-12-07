<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tasty Food</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <!-- 1. HERO + NAVBAR -->
    <header class="hero" id="home">
        <div class="container">
            <nav class="navbar">
                <a href="{{ url('/') }}" class="navbar__logo">TASTY FOOD</a>
                <ul class="navbar__menu">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang</a></li>
                    <li><a href="{{ url('/berita') }}">Berita</a></li>
                    <li><a href="{{ url('/galeri') }}">Galeri</a></li>
                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                </ul>
            </nav>

            <div class="hero__content">
                <span class="hero__line"></span>
                <h1 class="hero__title">
                    <span class="hero__title-light">HEALTHY</span>
                    <span class="hero__title-bold">TASTY FOOD</span>
                </h1>
                <p class="hero__text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare,
                    augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem
                    eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
                </p>
                <a href="{{ url('/tentang') }}" class="btn">Tentang Kami</a>
            </div>
        </div>

        <img class="hero__img" src="{{ asset('images/home/img-4.png') }}" alt="Healthy Tasty Food">
    </header>


    <!-- 2. TENTANG KAMI -->
    <section class="tentang" id="tentang">
        <div class="container">
            <h2 class="section-title">Tentang Kami</h2>
            <p class="tentang__text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare,
                augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem
                eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
            </p>
            <span class="tentang__line"></span>
        </div>
    </section>


    <!-- 3. LAYANAN -->
    <section class="layanan">
        <div class="container layanan__grid">

            <article class="layanan-card">
                <img class="layanan-card__img" src="{{ asset('images/home/img-1.png') }}" alt="Layanan 1">
                <h3 class="layanan-card__title">Lorem Ipsum</h3>
                <p class="layanan-card__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </article>

            <article class="layanan-card">
                <img class="layanan-card__img" src="{{ asset('images/home/img-2.png') }}" alt="Layanan 2">
                <h3 class="layanan-card__title">Lorem Ipsum</h3>
                <p class="layanan-card__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </article>

            <article class="layanan-card">
                <img class="layanan-card__img" src="{{ asset('images/home/img-3.png') }}" alt="Layanan 3">
                <h3 class="layanan-card__title">Lorem Ipsum</h3>
                <p class="layanan-card__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </article>

            <article class="layanan-card">
                <img class="layanan-card__img" src="{{ asset('images/home/img-4.png') }}" alt="Layanan 4">
                <h3 class="layanan-card__title">Lorem Ipsum</h3>
                <p class="layanan-card__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.</p>
            </article>

        </div>
    </section>


    <!-- 4. BERITA KAMI -->
    <section class="berita" id="berita">
        <div class="container">
            <h2 class="section-title">Berita Kami</h2>

            <div class="berita__grid">

                <!-- Berita Utama -->
                @if($beritaUtama)
                <article class="berita-card berita-card--utama" data-berita-id="utama">
                    <img class="berita-card__img" src="{{ asset('images/berita/' . $beritaUtama->gambar) }}" alt="{{ $beritaUtama->judul }}">
                    <div class="berita-card__body">
                        <h3 class="berita-card__title">{{ $beritaUtama->judul }}</h3>
                        <p class="berita-card__text">{{ Str::limit($beritaUtama->isi, 150) }}</p>
                    </div>
                    <div class="berita-card__footer">
                        <a href="{{ route('berita.detail', $beritaUtama->slug) }}" class="berita-card__link">Baca selengkapnya</a>
                        <i class="fa-solid fa-ellipsis berita-card__more"></i>
                    </div>
                </article>
                @endif

                <!-- Berita List -->
                @foreach ($beritaList as $berita)
                <article class="berita-card" data-berita-id="{{ $loop->iteration }}">
                    <img class="berita-card__img" src="{{ asset('images/berita/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                    <div class="berita-card__body">
                        <h3 class="berita-card__title">{{ $berita->judul }}</h3>
                        <p class="berita-card__text">{{ Str::limit($berita->isi, 80) }}</p>
                    </div>
                    <div class="berita-card__footer">
                       <a href="{{ route('berita.detail', $berita->slug) }}" class="berita-card__link">Baca selengkapnya</a>
                        <i class="fa-solid fa-ellipsis berita-card__more"></i>
                    </div>
                </article>
                @endforeach

            </div>
        </div>
    </section>


    <!-- 5. GALERI KAMI -->
    <section class="galeri" id="galeri">
        <div class="container">
            <h2 class="section-title">Galeri Kami</h2>

            <div class="galeri__grid">
                @foreach ($galeri as $foto)
                <figure class="galeri-card" data-galeri-id="{{ $loop->iteration }}">
                    <img class="galeri-card__img" src="{{ asset('images/makanan/' . $foto->gambar) }}" alt="{{ $foto->judul }}">
                </figure>
                @endforeach
            </div>

            <div class="galeri__action">
                <a href="{{ url('/galeri') }}" class="btn">Lihat Lebih Banyak</a>
            </div>
        </div>
    </section>


    <!-- 6. FOOTER -->
    <footer class="footer" id="kontak">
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

</body>
</html>