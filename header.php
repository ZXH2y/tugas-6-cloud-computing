<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Buku Pesan Mahasiswa') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="index.php" class="brand">Buku Pesan</a>
    <div>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <span>Halo, <?= e($_SESSION['nama']) ?></span>
            <a href="edit.php">Edit Pesan</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Daftar</a>
        <?php endif; ?>
    </div>
</nav>
<main>
