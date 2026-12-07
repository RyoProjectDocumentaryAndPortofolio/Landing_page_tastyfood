<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Tasty Food</title>
    <!-- Font Awesome buat Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">
            Tasty Food Admin
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="@yield('menu-dashboard')">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.berita.index') }}" class="@yield('menu-berita')">
                    <i class="fa-solid fa-newspaper"></i> Kelola Berita
                </a>
            </li>
            <li>
                <a href="{{ route('admin.galeri.index') }}" class="@yield('menu-image')">
                    <i class="fa-solid fa-image"></i> Kelola Galeri
                </a>
            </li>
            <li>
                <a href="{{ route('admin.halaman.index') }}" class="@yield('menu-halaman')">
                    <i class="fa-solid fa-file-lines"></i> Kelola Halaman
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pesan.index') }}" class="@yield('menu-pesan')">
                    <i class="fa-solid fa-envelope"></i> Pesan
                    @php $unread = \App\Models\Pesan::unreadCount(); @endphp
                    @if($unread > 0)
                        <span class="badge-notif">{{ $unread }}</span>
                    @endif
                </a>
            </li>
        </ul>
        <div class="logout-btn">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <h1 class="page-title">@yield('title')</h1>
        <div class="card">
            @yield('content')
        </div>
    </div>

</body>
</html>