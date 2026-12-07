@extends('admin.layout')

@section('title', 'Dashboard')
@section('menu-dashboard', 'active')

@section('content')
    <!-- Sambutan -->
    <div class="welcome-box">
        <h2>Halo, {{ Auth::user()->name }} 👋</h2>
        <p>Berikut adalah ringkasan data dan aktivitas terbaru di website Tasty Food.</p>
    </div>

    <!-- Kotak Statistik Minimalis -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <span>Total Berita</span>
                <i class="fa-regular fa-file-lines"></i>
            </div>
            <div class="stat-value">{{ $totalBerita }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span>Total Galeri</span>
                <i class="fa-regular fa-images"></i>
            </div>
            <div class="stat-value">{{ $totalGaleri }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span>Total Pengguna</span>
                <i class="fa-regular fa-user"></i>
            </div>
            <div class="stat-value">{{ $totalUser }}</div>
        </div>
    </div>

    <!-- Informasi Sistem -->
    <div class="recent-box">
        <h3>Informasi Sistem</h3>
        <ul class="recent-list">
            <li>Status Website <span>Online</span></li>
            <li>Versi Laravel <span>12.x</span></li>
            <li>Database <span>MySQL (Tersambung)</span></li>
        </ul>
    </div>
@endsection