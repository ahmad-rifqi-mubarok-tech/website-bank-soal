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

// Mengambil data soal
$query = $koneksi->prepare("SELECT * FROM soal WHERE id = ?");
$query->execute([$id]);
$soal = $query->fetch(PDO::FETCH_ASSOC);

if (!$soal) {
    die("Soal tidak ditemukan.");
}

// Mengambil daftar paket latihan
$paket = $koneksi->query(
    "SELECT * FROM latihan ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Menyimpan perubahan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $latihan_id = $_POST['latihan_id'];
    $pertanyaan = $_POST['pertanyaan'];
    $a = $_POST['pilihan_a'];
    $b = $_POST['pilihan_b'];
    $c = $_POST['pilihan_c'];
    $d = $_POST['pilihan_d'];
    $jawaban = $_POST['jawaban_benar'];

    $mapel_query = $koneksi->prepare(
        "SELECT mapel_id FROM latihan WHERE id = ?"
    );
    $mapel_query->execute([$latihan_id]);
    $mapel_id = $mapel_query->fetchColumn();

    $update = $koneksi->prepare(
        "UPDATE soal SET latihan_id=?, mapel_id=?, pertanyaan=?,
         pilihan_a=?, pilihan_b=?, pilihan_c=?, pilihan_d=?,
         jawaban_benar=? WHERE id=?"
    );

    $update->execute([
        $latihan_id, $mapel_id, $pertanyaan,
        $a, $b, $c, $d, $jawaban, $id
    ]);

    header("Location: daftar_soal.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Soal</title>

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
        <h3 class="fw-bold mb-1">Edit Soal</h3>
        <p class="text-muted mb-0">
            Ubah informasi soal sesuai kebutuhan.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Paket Latihan
                    </label>

                    <select name="latihan_id" class="form-select" required>
                        <?php foreach ($paket as $p) { ?>
                            <option
                                value="<?php echo $p['id']; ?>"
                                <?php echo $p['id'] == $soal['latihan_id'] ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($p['judul_latihan']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pertanyaan
                    </label>

                    <textarea
                        name="pertanyaan"
                        class="form-control"
                        rows="3"
                        required
                    ><?php echo htmlspecialchars($soal['pertanyaan']); ?></textarea>
                </div>

                <?php
                $pilihan = [
                    'pilihan_a' => 'Pilihan A',
                    'pilihan_b' => 'Pilihan B',
                    'pilihan_c' => 'Pilihan C',
                    'pilihan_d' => 'Pilihan D'
                ];

                foreach ($pilihan as $kolom => $label) {
                ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <?php echo $label; ?>
                        </label>

                        <input
                            type="text"
                            name="<?php echo $kolom; ?>"
                            class="form-control"
                            value="<?php echo htmlspecialchars($soal[$kolom]); ?>"
                            required
                        >
                    </div>

                <?php } ?>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Jawaban Benar
                    </label>

                    <select name="jawaban_benar" class="form-select" required>
                        <?php foreach (['A', 'B', 'C', 'D'] as $huruf) { ?>
                            <option
                                value="<?php echo $huruf; ?>"
                                <?php echo strtoupper($soal['jawaban_benar']) == $huruf ? 'selected' : ''; ?>
                            >
                                <?php echo $huruf; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="daftar_soal.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>