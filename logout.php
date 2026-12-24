
<?php
session_start();

// Hapus session pelanggan saja
unset($_SESSION['user']);

// Buat session ID baru
session_regenerate_id(true);

// Jika memilih Ganti Akun
if (isset($_GET['ganti'])) {
    header("Location: login.php");
    exit();
}

// Jika memilih Logout biasa
header("Location: ../gemincoffe/index.php");
exit();
?>
