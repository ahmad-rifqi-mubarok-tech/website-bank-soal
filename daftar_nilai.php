<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$paket = $koneksi->query("
    SELECT * FROM latihan ORDER BY judul_latihan ASC
")->fetchAll(PDO::FETCH_ASSOC);

$cari = $_GET['cari'] ?? '';
$filter_latihan = $_GET['latihan_id'] ?? '';

$sql = "SELECT hasil.*, users.nama_lengkap, latihan.judul_latihan
        FROM hasil
        JOIN users ON hasil.user_id = users.id
        JOIN latihan ON hasil.latihan_id = latihan.id
        WHERE (users.nama_lengkap LIKE ?
        OR latihan.judul_latihan LIKE ?)";

$params = ["%$cari%", "%$cari%"];

if ($filter_latihan != '') {
    $sql .= " AND hasil.latihan_id = ?";
    $params[] = $filter_latihan;
}

$sql .= " ORDER BY hasil.tanggal DESC";

$query = $koneksi->prepare($sql);
$query->execute($params);
$daftar_nilai = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Nilai - Bank Soal</title>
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
        <h3 class="fw-semibold">Daftar Nilai Siswa</h3>
        <p class="text-muted mb-0">Lihat dan cari hasil latihan seluruh siswa.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form method="GET" class="mb-4">

                <div class="input-group mb-2">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama siswa atau paket latihan..."
                           value="<?= htmlspecialchars($cari); ?>">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>
                </div>

                <div class="input-group">
                    <select name="latihan_id" class="form-select">
                        <option value="">Semua Paket Latihan</option>

                        <?php foreach ($paket as $p): ?>
                            <option value="<?= $p['id']; ?>"
                                <?= ($filter_latihan == $p['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($p['judul_latihan']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn btn-success">
                        Filter
                    </button>

                    <a href="daftar_nilai.php" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Paket Latihan</th>
                            <th>Jawaban Benar</th>
                            <th>Total Soal</th>
                            <th>Nilai</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($daftar_nilai) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftar_nilai as $n): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($n['nama_lengkap']); ?></td>
                                    <td><?= htmlspecialchars($n['judul_latihan']); ?></td>
                                    <td><?= (int)$n['jumlah_benar']; ?></td>
                                    <td><?= (int)$n['total_soal']; ?></td>
                                    <td class="fw-semibold">
                                        <?= number_format($n['nilai'], 0); ?>
                                    </td>
                                    <td><?= htmlspecialchars($n['tanggal']); ?></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Data nilai tidak ditemukan.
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