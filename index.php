<?php
include('connection.php');
$stmt = $pdo->query("SELECT id, nim, nama, pesan FROM mahasiswa ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$judul = 'Daftar Pesan Mahasiswa';
include('header.php');
?>
<h1>Daftar Pesan Mahasiswa</h1>

<?php if (!empty($_GET['msg'])): ?>
    <p class="info"><?= e($_GET['msg']) ?></p>
<?php endif; ?>

<?php if (!$rows): ?>
    <p>Belum ada data. <a href="register.php">Daftar sekarang</a>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Pesan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($r['nim']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= nl2br(e($r['pesan'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php include('footer.php'); ?>
