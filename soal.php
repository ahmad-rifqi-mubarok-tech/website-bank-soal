<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$koneksi = $db->getConnection();

$latihan = $db->show('latihan');
$pesan = "";

if (isset($_POST['simpan'])) {
    $query = $koneksi->prepare(
        "INSERT INTO soal
        (latihan_id, mapel_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $query->execute([
        $_POST['latihan_id'],
        $_POST['mapel_id'],
        $_POST['pertanyaan'],
        $_POST['pilihan_a'],
        $_POST['pilihan_b'],
        $_POST['pilihan_c'],
        $_POST['pilihan_d'],
        $_POST['jawaban_benar']
    ]);

    $pesan = "Soal berhasil disimpan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Soal - Bank Soal</title>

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
        <h3 class="fw-bold">Tambah Soal</h3>
        <p class="text-muted">
            Tambahkan soal pilihan ganda ke dalam paket latihan.
        </p>
    </div>

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Form Soal Pilihan Ganda</h5>

            <?php if ($pesan != "") { ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Paket Latihan</label>

                    <select name="latihan_id" id="latihan_id"
                        class="form-select" required>

                        <option value="">Pilih Paket Latihan</option>

                        <?php foreach ($latihan as $l) { ?>
                            <option
                                value="<?php echo $l['id']; ?>"
                                data-mapel="<?php echo $l['mapel_id']; ?>">

                                <?php echo htmlspecialchars($l['judul_latihan']); ?>

                            </option>
                        <?php } ?>

                    </select>
                </div>

                <input type="hidden" name="mapel_id" id="mapel_id">

                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control"
                        rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan A</label>
                    <input type="text" name="pilihan_a"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan B</label>
                    <input type="text" name="pilihan_b"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan C</label>
                    <input type="text" name="pilihan_c"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan D</label>
                    <input type="text" name="pilihan_d"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>

                    <select name="jawaban_benar" class="form-select" required>
                        <option value="">Pilih Jawaban Benar</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Soal
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

    <div class="text-center mt-4">
        <small class="text-muted">
            Website Pengelolaan Bank Soal dan Latihan
        </small>
    </div>

</div>

<script>
document.getElementById('latihan_id').addEventListener('change', function() {
    let pilihan = this.options[this.selectedIndex];

    document.getElementById('mapel_id').value =
        pilihan.dataset.mapel || '';
});
</script>

</body>
</html>