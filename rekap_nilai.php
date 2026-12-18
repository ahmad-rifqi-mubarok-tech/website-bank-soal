<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$sql = "SELECT
            users.id,
            users.nama_lengkap,
            COUNT(hasil.id) AS total_latihan,
            AVG(hasil.nilai) AS rata_rata,
            MAX(hasil.nilai) AS nilai_tertinggi
        FROM users
        LEFT JOIN hasil ON users.id = hasil.user_id
        WHERE users.role = 'siswa'
        GROUP BY users.id, users.nama_lengkap
        ORDER BY rata_rata DESC";

$query = $koneksi->query($sql);
$rekap = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Nilai - Bank Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="index.php" class="navbar-brand fw-semibold">Bank Soal</a>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-semibold">Rekap Nilai Siswa</h3>
        <p class="text-muted mb-0">
            Ringkasan jumlah latihan dan hasil nilai setiap siswa.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Total Latihan</th>
                            <th>Rata-rata Nilai</th>
                            <th>Nilai Tertinggi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($rekap) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($rekap as $r): ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($r['nama_lengkap']); ?>
                                    </td>

                                    <td><?= (int)$r['total_latihan']; ?></td>

                                    <td class="fw-semibold">
                                        <?= $r['rata_rata'] !== null
                                            ? number_format($r['rata_rata'], 2)
                                            : '-'; ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= $r['nilai_tertinggi'] !== null
                                            ? number_format($r['nilai_tertinggi'], 0)
                                            : '-'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data siswa.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <a href="index.php" class="btn btn-secondary mt-3">
                Kembali ke Dashboard
            </a>

        </div>
    </div>

</div>

</body>
</html>