
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'koneksi.php';

// MENGAMBIL SELURUH PRODUK
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");

if (!$data) {
    die("Gagal mengambil data produk: " . mysqli_error($conn));
}

$totalProduk = mysqli_num_rows($data);
$totalNilai = 0;
$produk = [];

while ($row = mysqli_fetch_assoc($data)) {
    $produk[] = $row;
    $totalNilai += (float) $row['harga'];
}

// MENGHITUNG TOTAL PESANAN
$queryPesanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan");

$totalPesanan = 0;

if ($queryPesanan) {
    $hasilPesanan = mysqli_fetch_assoc($queryPesanan);
    $totalPesanan = (int) $hasilPesanan['total'];
}

// MENGHITUNG TOTAL RESERVASI
$queryReservasi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM reservasi");

$totalReservasi = 0;

if ($queryReservasi) {
    $hasilReservasi = mysqli_fetch_assoc($queryReservasi);
    $totalReservasi = (int) $hasilReservasi['total'];
}

$namaAdmin = $_SESSION['admin_username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="dashboard-page">

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-coffee"></i>
            </div>

            <div>
                <h2>GEMIN</h2>
                <span>COFFEE ADMIN</span>
            </div>
        </div>

        <p class="sidebar-label">MENU UTAMA</p>

        <nav class="sidebar-menu">

            <a href="dashboard.php" class="menu-link active">
                <i class="fas fa-th-large"></i>
                Dashboard
            </a>

            <a href="produk.php" class="menu-link">
                <i class="fas fa-box-open"></i>
                Produk
            </a>

            <a href="pesanan.php" class="menu-link">
                <i class="fas fa-shopping-bag"></i>
                Pesanan
            </a>

            <a href="reservasi.php" class="menu-link">
                <i class="fas fa-calendar-check"></i>
                Reservasi
            </a>

            <a href="pelanggan.php" class="menu-link">
                <i class="fas fa-users"></i>
                Pelanggan
            </a>

            <a href="laporan.php" class="menu-link">
                <i class="fas fa-chart-line"></i>
                Laporan
            </a>

        </nav>

        <div class="sidebar-bottom">

            <p class="sidebar-label">AKUN</p>

            <a href="logout.php" class="menu-link logout-link">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>

        </div>

        <div class="sidebar-footer">
            <div class="footer-icon">
                <i class="fas fa-user"></i>
            </div>

            <div>
                <strong><?php echo htmlspecialchars($namaAdmin); ?></strong>
                <small>Administrator</small>
            </div>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <span class="topbar-subtitle">GEMIN COFFEE MANAGEMENT</span>
                <h1>Dashboard</h1>
                <p>Selamat datang kembali di halaman admin Gemin Coffee.</p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <strong><?php echo htmlspecialchars($namaAdmin); ?></strong>
                    <span>Administrator</span>
                </div>
            </div>

        </div>

        <!-- WELCOME BANNER -->
        <section class="welcome-banner">

            <div class="welcome-text">
                <span>WELCOME TO GEMIN COFFEE</span>

                <h2>Kelola Bisnis Kopi Anda dengan Mudah!</h2>

                <p>
                    Pantau produk dan kelola informasi Gemin Coffee
                    melalui halaman administrator.
                </p>

                <a href="tambah.php" class="banner-button">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>
            </div>

            <div class="banner-decoration">
                <i class="fas fa-mug-hot"></i>
            </div>

        </section>

        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon brown">
                    <i class="fas fa-box"></i>
                </div>

                <div class="stat-info">
                    <span>Total Produk</span>
                    <h2><?php echo $totalProduk; ?></h2>
                    <small>Produk terdaftar</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fas fa-coffee"></i>
                </div>

                <div class="stat-info">
                    <span>Nilai Harga Produk</span>
                    <h2>Rp <?php echo number_format($totalNilai, 0, ',', '.'); ?></h2>
                    <small>Akumulasi harga produk</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-shopping-bag"></i>
                </div>

                <div class="stat-info">
                    <span>Pesanan</span>
                    <h2><?php echo $totalPesanan; ?></h2>
                    <small>Total pesanan masuk</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon cream">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div class="stat-info">
                    <span>Reservasi</span>
                    <h2><?php echo $totalReservasi; ?></h2>
                    <small>Total reservasi masuk</small>
                </div>
            </div>

        </section>

        <!-- DAFTAR PRODUK -->
        <section class="content-card">

            <div class="card-heading">

                <div>
                    <span class="section-subtitle">MANAJEMEN PRODUK</span>
                    <h2>Daftar Produk Kopi</h2>
                    <p>Kelola daftar biji kopi yang tersedia di Gemin Coffee.</p>
                </div>

                <a href="tambah.php" class="add-button">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>

            </div>

            <div class="table-responsive">

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA PRODUK</th>
                            <th>HARGA</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($produk) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($produk as $row): ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <div class="product-name">
                                        <div class="product-icon">
                                            <i class="fas fa-coffee"></i>
                                        </div>

                                        <strong>
                                            <?php echo htmlspecialchars($row['nama']); ?>
                                        </strong>
                                    </div>
                                </td>

                                <td class="price">
                                    Rp <?php echo number_format((float)$row['harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <span class="status-badge">Tersedia</span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="edit.php?id=<?php echo (int)$row['id']; ?>"
                                           class="edit-button"
                                           title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="hapus.php?id=<?php echo (int)$row['id']; ?>"
                                           class="delete-button"
                                           title="Hapus Produk"
                                           onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-data">
                                <i class="fas fa-box-open"></i>

                                <strong>Belum Ada Produk</strong>

                                <span>
                                    Silakan tambahkan produk pertama Gemin Coffee.
                                </span>

                                <a href="tambah.php">
                                    Tambahkan Produk
                                </a>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Menampilkan <?php echo $totalProduk; ?> produk dalam database.
            </div>

        </section>

        <!-- FOOTER -->
        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Gemin Coffee.
            Admin Dashboard - All Rights Reserved.
        </footer>

    </main>

</div>

</body>
</html>
