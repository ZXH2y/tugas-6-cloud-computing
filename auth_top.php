<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> · Buku Pesan</title>
    <link rel="stylesheet" href="auth.css">
</head>

<body class="auth-page">

    <!-- Latar video drone kampus -->
    <video class="bg-video" autoplay muted loop playsinline preload="auto" poster="assets/kampus-poster.jpg">
        <source src="assets/kampus.mp4" type="video/mp4">
    </video>
    <div class="bg-overlay"></div>

    <header class="brand">
        <span class="brand-dot"></span> Umpar One Day
    </header>

    <div class="scene">
        <div class="card3d" id="card3d">
            <div class="card-glass"></div>
            <div class="card-shine" id="cardShine"></div>

            <div class="card-content">
                <div class="card-head">
                    <div>
                        <h1 class="z50"><?= e($judul) ?></h1>
                        <p class="z40"><?= e($subjudul) ?></p>
                    </div>
                    <a href="index.php" class="round-link z60" aria-label="Lihat daftar pesan" title="Lihat daftar pesan">
                        <!-- lucide: arrow-up-right -->
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 7h10v10" />
                            <path d="M7 17 17 7" />
                        </svg>
                    </a>
                </div>
