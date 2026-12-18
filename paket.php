<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$koneksi = $db->getConnection();

$pesan = "";
$jenis_pesan = "";

// Proses hapus paket beserta soal dan riwayat nilai
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_id'])) {
    $id = (int) $_POST['hapus_id'];

    try {
        $koneksi->beginTransaction();

        $hapus_hasil = $koneksi->prepare(
            "DELETE FROM hasil WHERE latihan_id = ?"
        );
        $hapus_hasil->execute([$id]);

        $hapus_soal = $koneksi->prepare(
            "DELETE FROM soal WHERE latihan_id = ?"
        );
        $hapus_soal->execute([$id]);

        $hapus_paket = $koneksi->prepare(
            "DELETE FROM latihan WHERE id = ?"
        );
        $hapus_paket->execute([$id]);

        $koneksi->commit();

        $pesan = "Paket, soal, dan riwayat nilai berhasil dihapus!";
        $jenis_pesan = "success";

    } catch (Exception $e) {
        $koneksi->rollBack();

        $pesan = "Paket gagal dihapus. Terjadi kesalahan database.";
        $jenis_pesan = "danger";
    }
}

// Proses tambah paket
if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul_latihan']);
    $deskripsi = trim($_POST['deskripsi']);
    $mapel_id = $_POST['mapel_id'];

    $query = $koneksi->prepare(
        "INSERT INTO latihan (mapel_id, judul_latihan, deskripsi)
         VALUES (?, ?, ?)"
    );

    $query->execute([$mapel_id, $judul, $deskripsi]);

    $pesan = "Paket latihan berhasil disimpan!";
    $jenis_pesan = "success";
}

// Mengambil daftar mata pelajaran
$mapel = $db->show('mapel');

// Mengambil daftar paket latihan
$daftar_paket = $koneksi->query(
    "SELECT latihan.*, mapel.nama_mapel
     FROM latihan
     JOIN mapel ON latihan.mapel_id = mapel.id
     ORDER BY latihan.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paket Latihan - Bank Soal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="index.php" class="navbar-brand fw-bold">Bank Soal</a>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Paket Latihan</h3>
        <p class="text-muted">
            Tambahkan dan kelola paket latihan siswa.
        </p>
    </div>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-<?php echo $jenis_pesan; ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Tambah Paket Latihan</h5>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Judul Latihan</label>
                    <input type="text" name="judul_latihan"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select" required>
                        <option value="">Pilih Mata Pelajaran</option>

                        <?php foreach ($mapel as $m) { ?>
                            <option value="<?php echo $m['id']; ?>">
                                <?php echo htmlspecialchars($m['nama_mapel']); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3"></textarea>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Paket
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Daftar Paket Latihan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Judul Latihan</th>
                            <th>Mata Pelajaran</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($daftar_paket as $p) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($p['judul_latihan']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($p['nama_mapel']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($p['deskripsi']); ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2 flex-wrap">

                                        <a href="detail_paket.php?id=<?php echo $p['id']; ?>"
                                            class="btn btn-info btn-sm text-white">
                                            Detail
                                        </a>

                                        <a href="edit_paket.php?id=<?php echo $p['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus paket ini beserta semua soal dan riwayat nilainya?');">

                                            <input type="hidden" name="hapus_id"
                                                value="<?php echo $p['id']; ?>">

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (count($daftar_paket) == 0) { ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada paket latihan.
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="text-center mt-4">
        <small class="text-muted">
            Website Pengelolaan Bank Soal dan Latihan
        </small>
    </div>

</div>

</body>
</html>