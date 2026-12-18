<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$koneksi = $db->getConnection();

// Proses hapus soal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_id'])) {
    $id = (int) $_POST['hapus_id'];

    $hapus = $koneksi->prepare("DELETE FROM soal WHERE id = ?");
    $hapus->execute([$id]);

    header("Location: daftar_soal.php");
    exit;
}

// Daftar paket latihan
$daftar_paket = $koneksi->query(
    "SELECT * FROM latihan ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Pencarian dan filter
$kata_kunci = $_GET['cari'] ?? '';
$filter_latihan = $_GET['latihan_id'] ?? '';

$sql = "SELECT soal.*, latihan.judul_latihan
        FROM soal
        JOIN latihan ON soal.latihan_id = latihan.id
        WHERE (soal.pertanyaan LIKE ? OR latihan.judul_latihan LIKE ?)";

$parameter = [
    "%$kata_kunci%",
    "%$kata_kunci%"
];

if ($filter_latihan !== '' && ctype_digit($filter_latihan)) {
    $sql .= " AND soal.latihan_id = ?";
    $parameter[] = $filter_latihan;
}

$sql .= " ORDER BY soal.id DESC";

$query = $koneksi->prepare($sql);
$query->execute($parameter);
$data_soal = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Soal</title>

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

        .table th {
            white-space: nowrap;
        }

        .table td {
            min-width: 100px;
        }

        .aksi {
            min-width: 90px;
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
        <h3 class="fw-bold mb-1">Daftar Soal</h3>
        <p class="text-muted mb-0">
            Kelola dan lihat soal yang sudah dibuat.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="GET" class="mb-4">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Cari Soal</label>
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari pertanyaan atau paket latihan..."
                            value="<?php echo htmlspecialchars($kata_kunci); ?>"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Filter Paket Latihan</label>
                        <select name="latihan_id" class="form-select">
                            <option value="">Semua Paket Latihan</option>

                            <?php foreach ($daftar_paket as $p) { ?>
                                <option
                                    value="<?php echo $p['id']; ?>"
                                    <?php echo $filter_latihan == $p['id'] ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($p['judul_latihan']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari
                        </button>
                    </div>

                </div>

                <a href="daftar_soal.php" class="btn btn-outline-secondary btn-sm mt-3">
                    Reset Filter
                </a>

            </form>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Data Soal</h5>
                <span class="badge bg-primary">
                    <?php echo count($data_soal); ?> Soal
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Paket Latihan</th>
                            <th>Pertanyaan</th>
                            <th>Pilihan A</th>
                            <th>Pilihan B</th>
                            <th>Pilihan C</th>
                            <th>Pilihan D</th>
                            <th>Jawaban Benar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($data_soal as $s) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($s['judul_latihan']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($s['pertanyaan']); ?>
                                </td>

                                <td><?php echo htmlspecialchars($s['pilihan_a']); ?></td>
                                <td><?php echo htmlspecialchars($s['pilihan_b']); ?></td>
                                <td><?php echo htmlspecialchars($s['pilihan_c']); ?></td>
                                <td><?php echo htmlspecialchars($s['pilihan_d']); ?></td>

                                <td>
                                    <span class="badge bg-success">
                                        <?php echo htmlspecialchars($s['jawaban_benar']); ?>
                                    </span>
                                </td>

                                <td class="aksi">
                                    <a
                                        href="edit_soal.php?id=<?php echo $s['id']; ?>"
                                        class="btn btn-warning btn-sm mb-1"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus soal ini?');"
                                    >
                                        <input
                                            type="hidden"
                                            name="hapus_id"
                                            value="<?php echo $s['id']; ?>"
                                        >

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (count($data_soal) == 0) { ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Soal tidak ditemukan.
                                </td>
                            </tr>
                        <?php } ?>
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