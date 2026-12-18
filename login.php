<?php
session_start();
include 'config.php';

$db = new Database();
$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = $db->getUser($username);

    $password_benar = false;

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $password_benar = true;
        } elseif ($password == $user['password']) {
            $password_benar = true;
        }
    }

    if ($user && $password_benar) {
        session_regenerate_id(true);

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: index.php");
            exit;
        } elseif ($user['role'] == 'siswa') {
            header("Location: latihan_siswa.php");
            exit;
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Bank Soal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 380px;">

        <h3 class="text-center mb-2">Bank Soal</h3>
        <p class="text-center text-muted mb-4">
            Silakan login untuk melanjutkan
        </p>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <p class="text-center mt-3 mb-0">
            Belum punya akun?
            <a href="daftar.php">Daftar di sini</a>
        </p>

    </div>
</div>

</body>
</html>