<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$koneksi = $db->getConnection();

$id = $_GET['id'] ?? 0;

// Mengambil data paket
$query = $koneksi->prepare(
    "SELECT latihan.*, mapel.nama_mapel
     FROM latihan
     JOIN mapel ON latihan.mapel_id = mapel.id
     WHERE latihan.id = ?"
);
$query->execute([$id]);
$paket = $query->fetch(PDO::FETCH_ASSOC);

if (!$paket) {
    die("Paket latihan tidak ditemukan.");
}

// Mengambil semua soal dalam paket
$query_soal = $koneksi->prepare(
    "SELECT * FROM soal WHERE latihan_id = ? ORDER BY id ASC"
);
$query_soal->execute([$id]);
$daftar_soal = $query_soal->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Paket Latihan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
        }

        .navbar {
            background-color: #0d6efd;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .soal-item {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 16px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand fw-semibold">
            Bank Soal
        </a>

        <a href="logout.php" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Detail Paket Latihan</h3>
        <p class="text-muted mb-0">
            Informasi paket dan daftar soal di dalamnya.
        </p>
    </div>

    <!-- Informasi Paket -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">
                <?php echo htmlspecialchars($paket['judul_latihan']); ?>
            </h4>

            <p class="mb-2">
                <strong>Mata Pelajaran:</strong>
                <?php echo htmlspecialchars($paket['nama_mapel']); ?>
            </p>

            <p class="mb-3">
                <strong>Deskripsi:</strong>
                <?php echo htmlspecialchars($paket['deskripsi']); ?>
            </p>

            <span class="badge bg-primary">
                <?php echo count($daftar_soal); ?> Soal
            </span>

        </div>
    </div>

    <!-- Daftar Soal -->
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">Daftar Soal</h5>

            <?php if (count($daftar_soal) > 0) { ?>

                <?php $no = 1; ?>

                <?php foreach ($daftar_soal as $s) { ?>

                    <div class="soal-item">

                        <h6 class="fw-semibold mb-3">
                            <?php echo $no++; ?>.
                            <?php echo htmlspecialchars($s['pertanyaan']); ?>
                        </h6>

                        <p class="mb-2">
                            A. <?php echo htmlspecialchars($s['pilihan_a']); ?>
                        </p>

                        <p class="mb-2">
                            B. <?php echo htmlspecialchars($s['pilihan_b']); ?>
                        </p>

                        <p class="mb-2">
                            C. <?php echo htmlspecialchars($s['pilihan_c']); ?>
                        </p>

                        <p class="mb-2">
                            D. <?php echo htmlspecialchars($s['pilihan_d']); ?>
                        </p>

                        <hr>

                        <p class="text-success fw-semibold mb-0">
                            Jawaban Benar:
                            <?php echo htmlspecialchars($s['jawaban_benar']); ?>
                        </p>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="text-center text-muted py-4">
                    Belum ada soal dalam paket ini.
                </p>

            <?php } ?>

            <a href="paket.php" class="btn btn-secondary mt-2">
                Kembali
            </a>

        </div>
    </div>

</div>

</body>
</html>