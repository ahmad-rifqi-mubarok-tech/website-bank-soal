<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$query = $koneksi->prepare("
    SELECT hasil.*, latihan.judul_latihan
    FROM hasil
    JOIN latihan ON hasil.latihan_id = latihan.id
    WHERE hasil.user_id = ?
    ORDER BY hasil.tanggal DESC
");

$query->execute([$_SESSION['id']]);
$riwayat = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Nilai - Bank Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-semibold">Bank Soal</span>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-semibold">Riwayat Nilai</h3>
        <p class="text-muted mb-0">Daftar hasil latihan yang sudah kamu kerjakan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <?php if (count($riwayat) > 0): ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Latihan</th>
                                <th>Benar</th>
                                <th>Total Soal</th>
                                <th>Nilai</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($r['judul_latihan']); ?></td>
                                    <td><?= (int)$r['jumlah_benar']; ?></td>
                                    <td><?= (int)$r['total_soal']; ?></td>
                                    <td class="fw-semibold">
                                        <?= number_format($r['nilai'], 0); ?>
                                    </td>
                                    <td><?= htmlspecialchars($r['tanggal']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="text-center py-4">
                    <p class="text-muted mb-0">Belum ada riwayat latihan.</p>
                </div>

            <?php endif; ?>

            <a href="latihan_siswa.php" class="btn btn-primary mt-3">
                Kembali
            </a>

        </div>
    </div>

</div>

</body>
</html>