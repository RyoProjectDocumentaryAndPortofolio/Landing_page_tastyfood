@extends('layout')

@section('title', 'Galeri Kami - Tasty Food')
@section('judul', 'Galeri Kami')

@section('content')

    <!-- Galeri: Slider + Grid (data dari database) -->
    @php $galeriList = $galeriList ?? []; @endphp

    @if (count($galeriList))

        <!-- Slider Foto -->
        <section class="galeri-slider">
            <div class="container">
                <div class="slider">
                    <img class="slider__img" id="sliderImg" alt="Foto galeri">
                    <button type="button" class="slider__btn slider__btn--kiri" id="sliderPrev" aria-label="Sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="slider__btn slider__btn--kanan" id="sliderNext" aria-label="Berikutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Grid Foto -->
        <section class="galeri-grid-wrap">
            <div class="container galeri-grid">
                @foreach ($galeriList as $foto)
                    <figure class="galeri-card" data-galeri-id="{{ $foto->id }}">
                        <img class="galeri-card__img" src="{{ asset('images/makanan/' . $foto->gambar) }}" alt="{{ $foto->judul }}">
                    </figure>
                @endforeach
            </div>
        </section>

    @else
        <section class="galeri-grid-wrap">
            <div class="container"><p class="kosong">Belum ada foto di galeri.</p></div>
        </section>
    @endif

@endsection

<!-- Script Slider -->
@push('scripts')
<script>
    const fotoList = document.querySelectorAll('.galeri-card__img');
    const sliderImg = document.getElementById('sliderImg');
    let urutan = 0;

    function tampilkan(i) {
        if (!fotoList.length) return;
        urutan = (i + fotoList.length) % fotoList.length;
        sliderImg.src = fotoList[urutan].src;
    }

    if (sliderImg) {
        document.getElementById('sliderPrev').addEventListener('click', () => tampilkan(urutan - 1));
        document.getElementById('sliderNext').addEventListener('click', () => tampilkan(urutan + 1));
        fotoList.forEach((img, i) => img.addEventListener('click', () => tampilkan(i)));
        tampilkan(0);
    }
</script>
@endpush