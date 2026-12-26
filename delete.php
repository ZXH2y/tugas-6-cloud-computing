<?php
include('connection.php');
wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    session_destroy();
    header('Location: index.php?msg=' . urlencode('Akun berhasil dihapus.'));
    exit;
}
header('Location: edit.php');
