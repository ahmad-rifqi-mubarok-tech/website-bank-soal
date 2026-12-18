<?php
session_start();
include 'config.php';

$db = new Database();
$koneksi = $db->getConnection();

$error = "";
$berhasil = "";

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama == "" || $username == "" || $password == "") {
        $error = "Semua kolom harus diisi!";
    } else {
        $cek = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
        $cek->execute([$username]);

        if ($cek->rowCount() > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (nama_lengkap, username, password, role)
                    VALUES (?, ?, ?, 'siswa')";

            $query = $koneksi->prepare($sql);
            $query->execute([$nama, $username, $password_hash]);

            $berhasil = "Pendaftaran berhasil! Silakan login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 380px;">

        <h3 class="text-center mb-2">Daftar Akun</h3>
        <p class="text-center text-muted mb-4">
            Silakan isi data untuk membuat akun siswa
        </p>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <?php if ($berhasil != "") { ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($berhasil); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="daftar" class="btn btn-primary w-100">
                Daftar
            </button>

        </form>

        <p class="text-center mt-3 mb-0">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </p>

    </div>
</div>

</body>
</html>