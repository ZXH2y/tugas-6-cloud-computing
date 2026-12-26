<?php
include('connection.php');

$error = '';
$nama = $nim = $pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $nim      = trim($_POST['nim'] ?? '');
    $password = $_POST['password'] ?? '';
    $pesan    = trim($_POST['pesan'] ?? '');

    if ($nama === '' || $nim === '' || $password === '') {
        $error = 'Nama, NIM, dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM mahasiswa WHERE nim = ?");
        $cek->execute([$nim]);
        if ($cek->fetch()) {
            $error = 'NIM sudah terdaftar.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO mahasiswa (nama, password, nim, pesan) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nama, password_hash($password, PASSWORD_DEFAULT), $nim, $pesan]);
            header('Location: login.php?msg=' . urlencode('Pendaftaran berhasil, silakan login.'));
            exit;
        }
    }
}

$judul = 'Daftar';
include('header.php');
?>
<h1>Daftar Mahasiswa</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <label>Nama <input type="text" name="nama" maxlength="100" value="<?= e($nama) ?>" required></label>
    <label>NIM <input type="text" name="nim" maxlength="20" value="<?= e($nim) ?>" required></label>
    <label>Password <input type="password" name="password" minlength="6" required></label>
    <label>Pesan <textarea name="pesan" rows="4"><?= e($pesan) ?></textarea></label>
    <button type="submit">Daftar</button>
</form>
<p>Sudah punya akun? <a href="login.php">Login</a></p>
<?php include('footer.php'); ?>
