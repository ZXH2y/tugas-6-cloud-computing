<?php
include('connection.php');
$stmt = $pdo->query("SELECT id, nim, nama, pesan FROM mahasiswa ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$judul = 'Daftar Pesan';
$subjudul = 'Pesan dari mahasiswa Umpar One Day';
include('header.php');
?>
<?php if (!empty($_GET['msg'])): ?>
    <p class="alert info"><?= e($_GET['msg']) ?></p>
<?php endif; ?>

<?php if (!$rows): ?>
    <p class="alt-link">Belum ada data. <a href="register.php">Daftar sekarang</a>.</p>
<?php else: ?>
    <div class="table-wrap">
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
    </div>
<?php endif; ?>
<?php include('footer.php'); ?>
