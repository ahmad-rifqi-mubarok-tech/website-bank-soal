<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM latihan WHERE id = ?");
$stmt->execute([$id]);
$paket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paket) {
    die("Paket latihan tidak ditemukan.");
}

$mapel = $conn->query(
    "SELECT * FROM mapel ORDER BY id ASC"
)->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    $mapel_id = $_POST['mapel_id'];
    $judul = $_POST['judul_latihan'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = $conn->prepare(
        "UPDATE latihan SET mapel_id = ?, judul_latihan = ?, deskripsi = ? WHERE id = ?"
    );

    $stmt->execute([$mapel_id, $judul, $deskripsi, $id]);

    header("Location: paket.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Paket Latihan</title>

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
        <h3 class="fw-bold mb-1">Edit Paket Latihan</h3>
        <p class="text-muted mb-0">
            Ubah informasi paket latihan.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Mata Pelajaran
                    </label>

                    <select name="mapel_id" class="form-select" required>
                        <?php foreach ($mapel as $m): ?>
                            <option
                                value="<?= $m['id']; ?>"
                                <?= $m['id'] == $paket['mapel_id'] ? 'selected' : ''; ?>
                            >
                                <?= htmlspecialchars($m['nama_mapel']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Judul Latihan
                    </label>

                    <input
                        type="text"
                        name="judul_latihan"
                        class="form-control"
                        value="<?= htmlspecialchars($paket['judul_latihan']); ?>"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="3"
                    ><?= htmlspecialchars($paket['deskripsi']); ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="paket.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>