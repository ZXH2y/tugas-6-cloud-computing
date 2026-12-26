<?php
include('connection.php');
wajib_login();

$id = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '') {
        $error = 'Nama wajib diisi.';
    } else {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nama = ?, pesan = ? WHERE id = ?");
        $stmt->execute([$nama, $pesan, $id]);
        $_SESSION['nama'] = $nama;
        header('Location: index.php?msg=' . urlencode('Data berhasil diperbarui.'));
        exit;
    }
}

$stmt = $pdo->prepare("SELECT nim, nama, pesan FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) { // akun sudah dihapus
    session_destroy();
    header('Location: login.php');
    exit;
}

$judul = 'Edit Pesan';
$subjudul = 'Perbarui data dan pesan kamu';
$panel = 'narrow';
include('header.php');
?>
<?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="auth-form">
    <label class="field"><span>NIM</span>
        <input type="text" value="<?= e($user['nim']) ?>" disabled>
    </label>
    <label class="field"><span>Nama</span>
        <input type="text" name="nama" maxlength="100" placeholder="Nama lengkap" value="<?= e($user['nama']) ?>" required>
    </label>
    <label class="field"><span>Pesan</span>
        <textarea name="pesan" rows="4" placeholder="Tulis pesan kamu..."><?= e($user['pesan']) ?></textarea>
    </label>
    <button type="submit" class="btn-glass">Simpan</button>
</form>

<form method="post" action="delete.php" onsubmit="return confirm('Yakin hapus akun?')">
    <button type="submit" class="btn-glass danger">Hapus Akun Saya</button>
</form>
<?php include('footer.php'); ?>
