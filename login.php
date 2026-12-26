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
include('header.php');
?>
<h1>Login</h1>
<?php if (!empty($_GET['msg'])): ?><p class="info"><?= e($_GET['msg']) ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <label>NIM <input type="text" name="nim" value="<?= e($nim) ?>" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button type="submit">Login</button>
</form>
<p>Belum punya akun? <a href="register.php">Daftar</a></p>
<?php include('footer.php'); ?>
