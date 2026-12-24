
<?php
session_start();
include '../admin/koneksi.php';

$pesan = "";
$jenis_pesan = "";

if (isset($_SESSION['user'])) {
    header("Location: ../gemincoffe/index.php");
    exit();
}

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
        $jenis_pesan = "error";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $jenis_pesan = "error";

    } else {
        // Periksa apakah email sudah terdaftar
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $pesan = "Email sudah terdaftar! Gunakan email lain.";
            $jenis_pesan = "error";

            mysqli_stmt_close($stmt);

        } else {
            mysqli_stmt_close($stmt);

            // Enkripsi password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan data pelanggan
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                // Arahkan ke halaman login setelah berhasil
                header("Location: login.php?daftar=berhasil");
                exit();

            } else {
                $pesan = "Registrasi gagal. Silakan coba kembali.";
                $jenis_pesan = "error";
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Pelanggan - Gemin Coffee</title>

    <link rel="stylesheet" href="../admin/admin.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-header">
            <i class="fas fa-mug-hot"></i>
            <h2>Registrasi Pelanggan</h2>
            <p>Gemin Coffee</p>
        </div>

        <div class="login-form">

            <?php if ($pesan != ""): ?>
                <div class="login-error">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        minlength="6"
                        required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="konfirmasi"
                        placeholder="Ulangi password"
                        required>
                </div>

                <button type="submit" name="daftar" class="login-button">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>

            </form>

            <p style="text-align:center; margin-top:20px;">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

            <p style="text-align:center; margin-top:10px;">
                <a href="../gemincoffe/index.php">Kembali ke Website</a>
            </p>

        </div>

    </div>

</body>
</html>
