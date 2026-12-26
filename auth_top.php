<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> · Buku Pesan</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body class="auth-page">
<div class="scene">
    <div class="card3d" id="card3d">
        <div class="card-layer">
            <img class="card-bg" src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80" alt="Kampus">
            <div class="card-overlay"></div>

            <div class="card-content">
                <div class="card-head">
                    <div>
                        <h1 class="z50"><?= e($judul) ?></h1>
                        <p class="z40"><?= e($subjudul) ?></p>
                    </div>
                    <a href="index.php" class="round-link z60" aria-label="Lihat daftar pesan">
                        <!-- lucide: arrow-up-right -->
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                    </a>
                </div>
