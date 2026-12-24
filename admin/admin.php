
<?php
include 'koneksi.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$query = "INSERT INTO admin (username, password)
          VALUES (?, ?)
          ON DUPLICATE KEY UPDATE password = VALUES(password)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun Admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}
?>
