<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Granthika</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <div class="logo">
    <img src="{{ asset('asset/logo.png')}}" alt="Logo Granthika">
    <span class="logo-text">Granthika</span>
</div>
</div>

    <div class="nav-right">
        <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
        <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Sudut Baca Digital: Ketenangan dalam Setiap Lembaran</h1>
        <p>
            Ruang baca tenang untuk menikmati bacaan, dengan sistem digital yang memudahkan 
            membaca di tempat maupun peminjaman.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('login') }}" class="btn-primary">Mulai Membaca →</a>
        </div>

        <div class="stats">
            <div class="stat-item">
                <h3>150+</h3>
                <p>Koleksi Buku</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p>Peminjaman Mudah</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p>Buku Fisik</p>
            </div>
        </div>
    </div>

    <div class="hero-image">
        <img src="{{ asset('asset/landing.png') }}" alt="Library">
    </div>
</section>

<div class="copyright">
    © {{ date('Y') }} Granthika. Seluruh hak cipta dilindungi.
</div>

</body>
</html>