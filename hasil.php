<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$latihan_id = $_POST['latihan_id'] ?? 0;
$jawaban_siswa = $_POST['jawaban'] ?? [];

$query = $koneksi->prepare(
    "SELECT * FROM soal WHERE latihan_id = ?"
);
$query->execute([$latihan_id]);

$soal = $query->fetchAll(PDO::FETCH_ASSOC);

$total_soal = count($soal);
$benar = 0;

foreach ($soal as $s) {
    $id = $s['id'];

    if (
        isset($jawaban_siswa[$id]) &&
        strtoupper($jawaban_siswa[$id]) == strtoupper($s['jawaban_benar'])
    ) {
        $benar++;
    }
}

$nilai = $total_soal > 0
    ? ($benar / $total_soal) * 100
    : 0;

$simpan = $koneksi->prepare(
    "INSERT INTO hasil
    (user_id, latihan_id, jumlah_benar, total_soal, nilai, tanggal)
    VALUES (?, ?, ?, ?, ?, NOW())"
);

$simpan->execute([
    $_SESSION['id'],
    $latihan_id,
    $benar,
    $total_soal,
    $nilai
]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Latihan</title>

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

        .nilai-box {
            background-color: #f0f5ff;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a href="latihan_siswa.php" class="navbar-brand fw-semibold">
            Bank Soal
        </a>

        <span class="text-white">
            <?php echo htmlspecialchars($_SESSION['nama']); ?>
        </span>
    </div>
</nav>

<div class="container py-5">

    <div class="card shadow-sm mx-auto text-center"
         style="max-width: 520px;">

        <div class="card-body p-4 p-md-5">

            <h3 class="fw-bold mb-2">
                Latihan Selesai!
            </h3>

            <p class="text-muted">
                Berikut hasil pengerjaan latihan kamu.
            </p>

            <div class="nilai-box p-4 my-4">

                <div class="display-2 fw-bold text-primary">
                    <?php echo number_format($nilai, 0); ?>
                </div>

                <p class="text-muted mb-0">
                    Nilai Kamu
                </p>

            </div>

            <div class="row g-2">

                <div class="col-4">
                    <div class="border rounded-3 p-3">
                        <h4 class="fw-bold">
                            <?php echo $total_soal; ?>
                        </h4>
                        <small class="text-muted">Total Soal</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="border rounded-3 p-3">
                        <h4 class="fw-bold text-success">
                            <?php echo $benar; ?>
                        </h4>
                        <small class="text-muted">Benar</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="border rounded-3 p-3">
                        <h4 class="fw-bold text-danger">
                            <?php echo $total_soal - $benar; ?>
                        </h4>
                        <small class="text-muted">Salah</small>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-grid gap-2">

                <a href="riwayat_nilai.php" class="btn btn-primary">
                    Lihat Riwayat Nilai
                </a>

                <a href="latihan_siswa.php" class="btn btn-outline-primary">
                    Kembali ke Daftar Latihan
                </a>

                <a href="logout.php" class="btn btn-outline-secondary">
                    Logout
                </a>

            </div>

        </div>
    </div>

</div>

</body>
</html>