<?php
include('connection.php');

$error = '';
$nim = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim      = trim($_POST['nim'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nama, password FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$nim]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        header('Location: index.php');
        exit;
    }
    $error = 'NIM atau password salah.';
}

$judul = 'Login';
$subjudul = 'Masuk ke Buku Pesan Mahasiswa';
include('auth_top.php');
?>
<form method="post" class="auth-form">
    <?php if (!empty($_GET['msg'])): ?><p class="alert info"><?= e($_GET['msg']) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

    <label class="field"><span>NIM</span>
        <input type="text" name="nim" placeholder="Masukkan NIM" value="<?= e($nim) ?>" required autofocus>
    </label>
    <label class="field"><span>Password</span>
        <input type="password" name="password" placeholder="••••••••" required>
    </label>
    <button type="submit" class="btn-glass">Login</button>
    <p class="alt-link">Belum punya akun? <a href="register.php">Daftar</a></p>
</form>
<?php include('auth_bottom.php'); ?>
