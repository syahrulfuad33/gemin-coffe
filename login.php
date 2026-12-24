
<?php
session_start();
include '../admin/koneksi.php';

$error = "";
$pesan = "";

// Jika pelanggan sudah login, arahkan ke halaman utama
if (isset($_SESSION['user'])) {
    header("Location: ../gemincoffe/index.php");
    exit();
}

// Pesan setelah berhasil registrasi
if (isset($_GET['daftar']) && $_GET['daftar'] == 'berhasil') {
    $pesan = "Registrasi berhasil! Silakan login menggunakan akun Anda.";
}

// Proses login pelanggan
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, nama, email, password FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if ($data && password_verify($password, $data['password'])) {

        // Perbarui session ID
        session_regenerate_id(true);

        // Simpan data pelanggan ke session
        $_SESSION['user'] = [
            'id' => $data['id'],
            'nama' => $data['nama'],
            'email' => $data['email']
        ];

        mysqli_stmt_close($stmt);

        // Masuk ke halaman utama
        header("Location: ../gemincoffe/index.php");
        exit();

    } else {
        $error = "Email atau password salah!";
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Pelanggan - Gemin Coffee</title>

    <link rel="stylesheet" href="../admin/admin.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-container">

        <h2>
            <i class="fas fa-mug-hot"></i><br>
            Login Pelanggan Gemin Coffee
        </h2>

        <form method="POST">

            <?php if ($pesan != ""): ?>
                <p style="color:green; text-align:center;">
                    <?= htmlspecialchars($pesan) ?>
                </p>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <p style="color:red; text-align:center;">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Masukkan email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required>

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required>

            <button type="submit" name="login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>

            <p style="text-align:center; margin-top:20px;">
                Belum punya akun?
                <a href="register.php">Daftar di sini</a>
            </p>

            <p style="text-align:center; margin-top:10px;">
                <a href="../gemincoffe/index.php">Kembali ke Website</a>
            </p>

        </form>

    </div>

</body>
</html>
