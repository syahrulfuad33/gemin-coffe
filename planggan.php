
<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: index.php");
    exit();
}

include 'koneksi.php';

$query = mysqli_query($conn, "SELECT id, nama, email, created_at FROM users ORDER BY id DESC");

if (!$query) {
    die("Gagal mengambil data pelanggan: " . mysqli_error($conn));
}

$totalPelanggan = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="dashboard-page">

<div class="dashboard-wrapper">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon"><i class="fas fa-coffee"></i></div>
            <div>
                <h2>GEMIN</h2>
                <span>COFFEE ADMIN</span>
            </div>
        </div>

        <p class="sidebar-label">MENU UTAMA</p>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="menu-link">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="produk.php" class="menu-link">
                <i class="fas fa-box-open"></i> Produk
            </a>

            <a href="pesanan.php" class="menu-link">
                <i class="fas fa-shopping-bag"></i> Pesanan
            </a>

            <a href="reservasi.php" class="menu-link">
                <i class="fas fa-calendar-check"></i> Reservasi
            </a>

            <a href="pelanggan.php" class="menu-link active">
                <i class="fas fa-users"></i> Pelanggan
            </a>

            <a href="laporan.php" class="menu-link">
                <i class="fas fa-chart-line"></i> Laporan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <p class="sidebar-label">AKUN</p>

            <a href="logout.php" class="menu-link logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <div>
                <span class="topbar-subtitle">GEMIN COFFEE MANAGEMENT</span>
                <h1>Data Pelanggan</h1>
                <p>Kelola informasi pelanggan Gemin Coffee.</p>
            </div>
        </div>

        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon brown">
                    <i class="fas fa-users"></i>
                </div>

                <div class="stat-info">
                    <span>Total Pelanggan</span>
                    <h2><?php echo $totalPelanggan; ?></h2>
                    <small>Akun terdaftar</small>
                </div>
            </div>

        </section>

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <span class="section-subtitle">DATA PENGGUNA</span>
                    <h2>Daftar Pelanggan</h2>
                    <p>Informasi akun pelanggan yang telah mendaftar.</p>
                </div>
            </div>

            <div class="table-responsive">

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA PELANGGAN</th>
                            <th>EMAIL</th>
                            <th>TANGGAL DAFTAR</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalPelanggan > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($query)): ?>

                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <div class="product-name">
                                        <div class="product-icon">
                                            <i class="fas fa-user"></i>
                                        </div>

                                        <strong>
                                            <?php echo htmlspecialchars($row['nama']); ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>

                                <td>
                                    <?php echo date('d-m-Y', strtotime($row['created_at'])); ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-data">
                                <i class="fas fa-users"></i>
                                <strong>Belum Ada Pelanggan</strong>
                                <span>Data pelanggan akan muncul setelah melakukan pendaftaran.</span>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Total <?php echo $totalPelanggan; ?> pelanggan terdaftar.
            </div>

        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Gemin Coffee. All Rights Reserved.
        </footer>

    </main>

</div>

</body>
</html>
