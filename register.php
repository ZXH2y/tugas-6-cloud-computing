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
$subjudul = 'Buat akun mahasiswa baru';
include('auth_top.php');
?>
                <form method="post" class="auth-form">
                    <?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

                    <label class="field"><span>Nama</span>
                        <input type="text" name="nama" maxlength="100" placeholder="Nama lengkap" value="<?= e($nama) ?>" required autofocus>
                    </label>
                    <label class="field"><span>NIM</span>
                        <input type="text" name="nim" maxlength="20" placeholder="Contoh: 223280019" value="<?= e($nim) ?>" required>
                    </label>
                    <label class="field"><span>Password</span>
                        <input type="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                    </label>
                    <label class="field"><span>Pesan</span>
                        <textarea name="pesan" rows="3" placeholder="Tulis pesan kamu..."><?= e($pesan) ?></textarea>
                    </label>
                    <button type="submit" class="btn-glass">Daftar</button>
                    <p class="alt-link">Sudah punya akun? <a href="login.php">Login</a></p>
                </form>
<?php include('auth_bottom.php'); ?>
