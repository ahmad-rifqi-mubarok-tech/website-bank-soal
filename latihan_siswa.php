<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$query = $koneksi->query(
    "SELECT latihan.*, mapel.nama_mapel
     FROM latihan
     JOIN mapel ON latihan.mapel_id = mapel.id
     ORDER BY latihan.id DESC"
);

$latihan = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Latihan</title>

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

        .card-latihan {
            transition: none;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">

        <a href="latihan_siswa.php" class="navbar-brand fw-semibold">
            Bank Soal
        </a>

        <div class="d-flex align-items-center gap-2 flex-wrap">

            <span class="text-white">
                Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
            </span>

            <a href="riwayat_nilai.php" class="btn btn-light btn-sm">
                Riwayat Nilai
            </a>

            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>

        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Daftar Paket Latihan</h3>
        <p class="text-muted mb-0">
            Pilih paket latihan yang ingin kamu kerjakan.
        </p>
    </div>

    <div class="row g-4">

        <?php if (count($latihan) > 0) { ?>

            <?php foreach ($latihan as $l) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card card-latihan shadow-sm h-100">

                        <div class="card-body p-4">

                            <span class="badge bg-primary mb-3">
                                <?php echo htmlspecialchars($l['nama_mapel']); ?>
                            </span>

                            <h5 class="fw-bold mb-3">
                                <?php echo htmlspecialchars($l['judul_latihan']); ?>
                            </h5>

                            <p class="text-muted mb-4">
                                <?php echo htmlspecialchars($l['deskripsi']); ?>
                            </p>

                            <a
                                href="kerjakan.php?id=<?php echo $l['id']; ?>"
                                class="btn btn-primary"
                            >
                                Mulai Latihan
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-5">
                        <h5 class="text-muted">
                            Belum ada paket latihan tersedia.
                        </h5>
                    </div>
                </div>
            </div>

        <?php } ?>

    </div>

    <div class="text-center mt-5">
        <small class="text-muted">
            Website Pengelolaan Bank Soal dan Latihan
        </small>
    </div>

</div>

</body>
</html>