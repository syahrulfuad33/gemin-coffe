
<?php
session_start();
include 'koneksi.php';

$error = "";

// Jika sudah login sebagai admin
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: dashboard.php");
    exit();
}

// Jika sudah login sebagai pelanggan
if (isset($_SESSION['user'])) {
    header("Location: ../gemincoffe/index.php");
    exit();
}

// Proses login
if (isset($_POST['login'])) {

    $jenis_akun = $_POST['jenis_akun'] ?? '';
    $identitas = trim($_POST['identitas'] ?? '');
    $password = $_POST['password'] ?? '';

    // Login sebagai pelanggan
    if ($jenis_akun === 'user') {

        $query = "SELECT id, nama, email, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "s", $identitas);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if ($data && password_verify($password, $data['password'])) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $data['id'],
                'nama' => $data['nama'],
                'email' => $data['email']
            ];

            mysqli_stmt_close($stmt);

            header("Location: ../gemincoffe/index.php");
            exit();

        } else {
            $error = "Email atau password pelanggan salah!";
        }

        mysqli_stmt_close($stmt);

    // Login sebagai admin
    } elseif ($jenis_akun === 'admin') {

        $query = "SELECT * FROM admin WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "s", $identitas);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if ($data && password_verify($password, $data['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin'] = true;
            $_SESSION['admin_id'] = $data['id'];

            mysqli_stmt_close($stmt);

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Username atau password admin salah!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $error = "Silakan pilih jenis akun terlebih dahulu!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-header">
            <i class="fas fa-mug-hot"></i>
            <h2>Login Gemin Coffee</h2>
            <p>Silakan masuk menggunakan akun Anda</p>
        </div>

        <div class="login-form">

            <?php if ($error != ""): ?>
                <div class="login-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Masuk Sebagai</label>

                    <select name="jenis_akun" required>
                        <option value="">-- Pilih Jenis Akun --</option>
                        <option value="user"
                            <?= (($_POST['jenis_akun'] ?? '') === 'user') ? 'selected' : '' ?>>
                            Pelanggan
                        </option>
                        <option value="admin"
                            <?= (($_POST['jenis_akun'] ?? '') === 'admin') ? 'selected' : '' ?>>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Email / Username</label>
                    <input
                        type="text"
                        name="identitas"
                        placeholder="Masukkan email atau username"
                        value="<?= htmlspecialchars($_POST['identitas'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>
                </div>

                <button type="submit" name="login" class="login-button">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

            </form>

            <p style="text-align:center; margin-top:20px;">
                Belum punya akun pelanggan?
                <a href="../user/register.php">Daftar di sini</a>
            </p>

            <p style="text-align:center; margin-top:10px;">
                <a href="../gemincoffe/index.php">Kembali ke Website</a>
            </p>

        </div>
    </div>

</body>
</html>
