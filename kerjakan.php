<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$id_latihan = $_GET['id'] ?? 0;

$query = $koneksi->prepare(
    "SELECT * FROM soal WHERE latihan_id = ? ORDER BY id ASC"
);
$query->execute([$id_latihan]);

$soal = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kerjakan Soal</title>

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
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-check {
            padding: 10px 10px 10px 35px;
            border-radius: 6px;
        }

        .form-check:hover {
            background-color: #f5f7fb;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a href="latihan_siswa.php" class="navbar-brand fw-semibold">
            Bank Soal
        </a>

        <a href="logout.php" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container py-4">

    <div class="card shadow-sm mx-auto" style="max-width: 750px;">

        <div class="card-body p-4">

            <div class="mb-4">
                <h3 class="fw-bold mb-1">Kerjakan Soal Latihan</h3>
                <p class="text-muted mb-0">
                    Pilih satu jawaban yang paling tepat pada setiap soal.
                </p>
            </div>

            <?php if (count($soal) > 0) { ?>

                <div class="alert alert-primary">
                    Jumlah soal: <?php echo count($soal); ?>
                </div>

                <form method="POST" action="hasil.php">

                    <input
                        type="hidden"
                        name="latihan_id"
                        value="<?php echo htmlspecialchars($id_latihan); ?>"
                    >

                    <?php $no = 1; ?>

                    <?php foreach ($soal as $s) { ?>

                        <div class="soal-item">

                            <h5 class="fw-semibold mb-3">
                                <?php echo $no++; ?>.
                                <?php echo htmlspecialchars($s['pertanyaan']); ?>
                            </h5>

                            <?php
                            $pilihan = [
                                'A' => 'pilihan_a',
                                'B' => 'pilihan_b',
                                'C' => 'pilihan_c',
                                'D' => 'pilihan_d'
                            ];

                            foreach ($pilihan as $huruf => $kolom) {
                            ?>

                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="jawaban[<?php echo $s['id']; ?>]"
                                        value="<?php echo $huruf; ?>"
                                        id="soal<?php echo $s['id'] . $huruf; ?>"
                                        required
                                    >

                                    <label
                                        class="form-check-label"
                                        for="soal<?php echo $s['id'] . $huruf; ?>"
                                    >
                                        <?php echo $huruf . '. ' . htmlspecialchars($s[$kolom]); ?>
                                    </label>
                                </div>

                            <?php } ?>

                        </div>

                    <?php } ?>

                    <button type="submit" class="btn btn-primary">
                        Selesai dan Lihat Nilai
                    </button>

                    <a href="latihan_siswa.php" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            <?php } else { ?>

                <div class="text-center py-4">
                    <h5 class="text-muted">
                        Belum ada soal dalam paket latihan ini.
                    </h5>

                    <a href="latihan_siswa.php" class="btn btn-secondary mt-3">
                        Kembali
                    </a>
                </div>

            <?php } ?>

        </div>
    </div>

</div>

</body>
</html>