<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Daftar Pesan') ?> · Buku Pesan</title>
    <!-- auth.css = tema utama (latar, kartu kaca, form), style.css = tambahan halaman dalam -->
    <link rel="stylesheet" href="auth.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page app-page">

    <!-- Latar video drone kampus -->
    <video class="bg-video" autoplay muted loop playsinline preload="auto" poster="assets/kampus-poster.jpg">
        <source src="assets/kampus.mp4" type="video/mp4">
    </video>
    <div class="bg-overlay"></div>

    <nav class="topbar">
        <a href="index.php" class="brand"><span class="brand-dot"></span> Umpar One Day</a>
        <div class="nav-links">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span class="nav-user">Halo, <?= e($_SESSION['nama']) ?></span>
                <a href="edit.php" class="nav-pill">Edit Pesan</a>
                <a href="logout.php" class="nav-pill">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-pill">Login</a>
                <a href="register.php" class="nav-pill">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="panel <?= e($panel ?? '') ?>">
        <div class="card-glass"></div>
        <div class="panel-content">
            <div class="card-head">
                <div>
                    <h1><?= e($judul ?? 'Daftar Pesan') ?></h1>
                    <?php if (!empty($subjudul)): ?><p><?= e($subjudul) ?></p><?php endif; ?>
                </div>
            </div>
