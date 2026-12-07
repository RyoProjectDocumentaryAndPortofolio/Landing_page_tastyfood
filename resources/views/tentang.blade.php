{{-- resources/views/tentang.blade.php  (halaman statis, tidak pakai database) --}}
@extends('layout')

@section('title', 'Tentang Kami - Tasty Food')
@section('judul', 'Tentang Kami')

@section('content')

    {{-- ---------- TASTY FOOD (teks kiri, 2 foto kanan) ---------- --}}
     <section class="tentang tentang--abu">
        <div class="container tentang__row">
            <div class="tentang__teks">
                <h2 class="tentang__judul">{{ $halaman->tentang ?? 'Tentang Kami' }}</h2>
                <p class="tentang__tebal">{{ $halaman->deskripsi ?? '' }}</p>
            </div>
            <div class="tentang__foto tentang__foto--dua">
                <img src="{{ asset('images/tentang-1.jpg') }}" alt="Tasty Food 1">
                <img src="{{ asset('images/tentang-2.jpg') }}" alt="Tasty Food 2">
            </div>
        </div>
    </section>

    {{-- ---------- VISI (2 foto kiri, teks kanan) ---------- --}}
        <section class="tentang">
        <div class="container tentang__row">
            <!-- ... gambar biarkan ... -->
            <div class="tentang__teks">
                <h2 class="tentang__judul">Visi</h2>
                <p>{{ $halaman->visi ?? '' }}</p>
            </div>
        </div>
    </section>

    {{-- ---------- MISI (teks kiri, 1 foto lebar kanan) ---------- --}}
      <section class="tentang">
        <div class="container tentang__row">
            <div class="tentang__teks">
                <h2 class="tentang__judul">Misi</h2>
                <p>{{ $halaman->misi ?? '' }}</p>
            </div>
            <!-- ... gambar biarkan ... -->
        </div>
    </section>

@endsection
