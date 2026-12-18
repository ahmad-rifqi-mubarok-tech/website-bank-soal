<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';
$db = new Database();
$koneksi = $db->getConnection();

// Menghitung statistik
$total_mapel = $koneksi->query("SELECT COUNT(*) FROM mapel")->fetchColumn();
$total_paket = $koneksi->query("SELECT COUNT(*) FROM latihan")->fetchColumn();
$total_soal = $koneksi->query("SELECT COUNT(*) FROM soal")->fetchColumn();
$total_siswa = $koneksi->query("SELECT COUNT(*) FROM users WHERE role = 'siswa'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Bank Soal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">Bank Soal</span>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Admin</h3>
        <p class="text-muted mb-0">
            Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
        </p>
        <p class="text-muted">
            Kelola paket latihan, soal, dan nilai siswa melalui menu berikut.
        </p>
    </div>

    <h5 class="fw-bold mb-3">Statistik Website</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Mata Pelajaran</p>
                    <h3 class="fw-bold mb-0"><?php echo $total_mapel; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Paket Latihan</p>
                    <h3 class="fw-bold mb-0"><?php echo $total_paket; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Soal</p>
                    <h3 class="fw-bold mb-0"><?php echo $total_soal; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Siswa</p>
                    <h3 class="fw-bold mb-0"><?php echo $total_siswa; ?></h3>
                </div>
            </div>
        </div>

    </div>

    <h5 class="fw-bold mb-3">Menu Admin</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Tambah Paket Latihan</h5>
                    <p class="text-muted">
                        Buat dan tambahkan paket latihan baru.
                    </p>
                    <a href="paket.php" class="btn btn-primary">Buka Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Tambah Soal</h5>
                    <p class="text-muted">
                        Tambahkan soal pilihan ganda ke paket latihan.
                    </p>
                    <a href="soal.php" class="btn btn-primary">Buka Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Daftar Soal</h5>
                    <p class="text-muted">
                        Lihat dan kelola seluruh soal yang sudah dibuat.
                    </p>
                    <a href="daftar_soal.php" class="btn btn-primary">Buka Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Daftar Nilai Siswa</h5>
                    <p class="text-muted">
                        Lihat hasil dan nilai latihan seluruh siswa.
                    </p>
                    <a href="daftar_nilai.php" class="btn btn-primary">Buka Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Rekap Nilai Siswa</h5>
                    <p class="text-muted">
                        Lihat rata-rata nilai dan jumlah latihan setiap siswa.
                    </p>
                    <a href="rekap_nilai.php" class="btn btn-primary">Buka Menu</a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <small class="text-muted">
            Website Pengelolaan Bank Soal dan Latihan
        </small>
    </div>

</div>

</body>
</html>