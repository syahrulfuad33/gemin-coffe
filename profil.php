
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include '../admin/koneksi.php';

$userId = (int)($_SESSION['user']['id'] ?? 0);
$nama = $_SESSION['user']['nama'] ?? 'Pelanggan';
$email = $_SESSION['user']['email'] ?? '';
$inisial = strtoupper(substr($nama, 0, 1));

if ($userId <= 0) {
    die("ID pelanggan tidak ditemukan. Silakan logout dan login kembali.");
}

// AMBIL RIWAYAT PESANAN
$pesanan = [];

$stmtPesanan = mysqli_prepare(
    $conn,
    "SELECT * FROM pesanan WHERE user_id = ? ORDER BY id DESC"
);

if ($stmtPesanan) {
    mysqli_stmt_bind_param($stmtPesanan, "i", $userId);
    mysqli_stmt_execute($stmtPesanan);
    $resultPesanan = mysqli_stmt_get_result($stmtPesanan);

    while ($row = mysqli_fetch_assoc($resultPesanan)) {
        $pesanan[] = $row;
    }

    mysqli_stmt_close($stmtPesanan);
}

// AMBIL RIWAYAT RESERVASI
$reservasi = [];

$stmtReservasi = mysqli_prepare(
    $conn,
    "SELECT * FROM reservasi WHERE user_id = ? ORDER BY id DESC"
);

if ($stmtReservasi) {
    mysqli_stmt_bind_param($stmtReservasi, "i", $userId);
    mysqli_stmt_execute($stmtReservasi);
    $resultReservasi = mysqli_stmt_get_result($stmtReservasi);

    while ($row = mysqli_fetch_assoc($resultReservasi)) {
        $reservasi[] = $row;
    }

    mysqli_stmt_close($stmtReservasi);
}

// FORMAT RUPIAH
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Akun Saya - Gemin Coffee</title>

    <link rel="stylesheet" href="profil.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="account-container">

    <!-- HEADER PROFIL -->
    <div class="profile-header">

        <div class="profile-top">
            <a href="../gemincoffe/index.php" class="back-home">
                <i class="fas fa-arrow-left"></i>
            </a>

            <h2>Akun Saya</h2>

            <a href="../gemincoffe/index.php" class="home-icon">
                <i class="fas fa-home"></i>
            </a>
        </div>

        <div class="profile-info">

            <div class="profile-avatar">
                <?= htmlspecialchars($inisial) ?>
            </div>

            <div class="profile-detail">
                <h3><?= htmlspecialchars($nama) ?></h3>

                <p>
                    <i class="fas fa-envelope"></i>
                    <?= htmlspecialchars($email) ?>
                </p>

                <span class="member-label">
                    <i class="fas fa-crown"></i> Member Gemin Coffee
                </span>
            </div>

            <a href="logout.php" class="logout-btn"
               onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt"></i>
                Keluar
            </a>

        </div>
    </div>

    <!-- TAB BELI DAN VIDEO -->
    <div class="account-tabs">
        <a href="#pesanan" class="tab active">Beli</a>
        <a href="#video" class="tab">Video</a>
    </div>

    <!-- PESANAN SAYA -->
    <section class="account-section" id="pesanan">

        <div class="section-heading">
            <h3>Pesanan Saya</h3>
            <span><?= count($pesanan) ?> pesanan tercatat</span>
        </div>

        <div class="order-menu">

            <a href="#riwayat-pesanan" class="order-item">
                <div class="order-icon">
                    <i class="far fa-credit-card"></i>
                </div>
                <p>Belum Bayar</p>
            </a>

            <a href="#riwayat-pesanan" class="order-item">
                <div class="order-icon">
                    <i class="fas fa-box"></i>
                </div>
                <p>Dikemas</p>
            </a>

            <a href="#riwayat-pesanan" class="order-item">
                <div class="order-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <p>Dikirim</p>
            </a>

            <a href="#riwayat-pesanan" class="order-item">
                <div class="order-icon">
                    <i class="fas fa-star"></i>
                </div>
                <p>Beri Penilaian</p>
            </a>

        </div>

    </section>

    <!-- RIWAYAT PESANAN -->
    <section class="account-section" id="riwayat-pesanan">

        <div class="section-heading">
            <h3>Riwayat Pesanan</h3>
            <span>Daftar pembelian kopi Anda</span>
        </div>

        <?php if (!empty($pesanan)): ?>

            <?php foreach ($pesanan as $item): ?>

                <div class="history-card">

                    <div class="history-header">
                        <strong>
                            <i class="fas fa-shopping-bag"></i>
                            Pesanan #<?= (int)$item['id'] ?>
                        </strong>

                        <span class="history-status">
                            <?= htmlspecialchars($item['status'] ?? '-') ?>
                        </span>
                    </div>

                    <p>
                        <i class="far fa-calendar"></i>
                        <?= htmlspecialchars($item['created_at'] ?? '-') ?>
                    </p>

                    <div class="history-detail">

                        <?php
                        $detailProduk = json_decode(
                            $item['detail_produk'] ?? '[]',
                            true
                        );
                        ?>

                        <?php if (is_array($detailProduk) && !empty($detailProduk)): ?>

                            <?php foreach ($detailProduk as $produk): ?>

                                <div class="history-product">
                                    <span>
                                        <?= htmlspecialchars($produk['nama'] ?? 'Produk') ?>
                                        x <?= (int)($produk['jumlah'] ?? 0) ?>
                                    </span>

                                    <span>
                                        <?= rupiah($produk['subtotal'] ?? 0) ?>
                                    </span>
                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>
                            <p>Detail produk tidak tersedia.</p>
                        <?php endif; ?>

                    </div>

                    <div class="history-total">
                        <span>Total Pembayaran</span>
                        <strong>
                            <?= rupiah($item['total'] ?? 0) ?>
                        </strong>
                    </div>

                    <p class="history-payment">
                        Pembayaran:
                        <?= htmlspecialchars($item['pembayaran'] ?? '-') ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="history-empty">
                <i class="fas fa-shopping-bag"></i>
                <p>Belum ada pesanan.</p>
                <a href="../gemincoffe/menu.php">Mulai Belanja</a>
            </div>

        <?php endif; ?>

    </section>

    <!-- RESERVASI SAYA -->
    <section class="account-section" id="riwayat-reservasi">

        <div class="section-heading">
            <h3>Reservasi Saya</h3>
            <span><?= count($reservasi) ?> reservasi tercatat</span>
        </div>

        <?php if (!empty($reservasi)): ?>

            <?php foreach ($reservasi as $item): ?>

                <div class="history-card">

                    <div class="history-header">
                        <strong>
                            <i class="fas fa-calendar-check"></i>
                            Reservasi #<?= (int)$item['id'] ?>
                        </strong>

                        <span class="history-status">
                            <?= htmlspecialchars($item['status'] ?? 'Menunggu Konfirmasi') ?>
                        </span>
                    </div>

                    <div class="reservation-info">

                        <p>
                            <i class="fas fa-user"></i>
                            <?= htmlspecialchars($item['nama'] ?? '-') ?>
                        </p>

                        <p>
                            <i class="fas fa-phone"></i>
                            <?= htmlspecialchars($item['telepon'] ?? '-') ?>
                        </p>

                        <p>
                            <i class="far fa-calendar"></i>
                            <?= htmlspecialchars($item['tanggal'] ?? '-') ?>
                        </p>

                        <p>
                            <i class="far fa-clock"></i>
                            <?= htmlspecialchars($item['waktu'] ?? '-') ?>
                        </p>

                        <p>
                            <i class="fas fa-users"></i>
                            <?= (int)($item['jumlah_orang'] ?? 0) ?> orang
                        </p>

                        <?php if (!empty($item['catatan'])): ?>
                            <p>
                                <i class="fas fa-sticky-note"></i>
                                <?= htmlspecialchars($item['catatan']) ?>
                            </p>
                        <?php endif; ?>

                    </div>

                    <div class="history-detail">

                        <strong>Menu yang dipesan:</strong>

                        <?php
                        $detailMenu = json_decode(
                            $item['detail_pesanan'] ?? '[]',
                            true
                        );
                        ?>

                        <?php if (is_array($detailMenu) && !empty($detailMenu)): ?>

                            <?php foreach ($detailMenu as $menuItem): ?>

                                <div class="history-product">
                                    <span>
                                        <?= htmlspecialchars($menuItem['nama'] ?? 'Menu') ?>
                                        x <?= (int)($menuItem['jumlah'] ?? 0) ?>
                                    </span>

                                    <span>
                                        <?= rupiah($menuItem['subtotal'] ?? 0) ?>
                                    </span>
                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>
                            <p>Detail menu tidak tersedia.</p>
                        <?php endif; ?>

                    </div>

                    <div class="history-total">
                        <span>Total Pesanan</span>
                        <strong>
                            <?= rupiah($item['total'] ?? 0) ?>
                        </strong>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="history-empty">
                <i class="fas fa-calendar-check"></i>
                <p>Belum ada reservasi.</p>
                <a href="../gemincoffe/reservation.php">Buat Reservasi</a>
            </div>

        <?php endif; ?>

    </section>

    <!-- LAYANAN SAYA -->
    <section class="account-section">

        <div class="section-heading">
            <h3>Layanan Saya</h3>
            <span>Informasi dan layanan Gemin Coffee</span>
        </div>

        <div class="service-menu">

            <a href="../gemincoffe/menu.php" class="service-item">
                <div class="service-icon">
                    <i class="fas fa-mug-hot"></i>
                </div>
                <p>Belanja Kopi</p>
            </a>

            <a href="../gemincoffe/reservation.php" class="service-item">
                <div class="service-icon">
                    <i class="far fa-calendar-check"></i>
                </div>
                <p>Reservasi</p>
            </a>

            <a href="../gemincoffe/contact.php" class="service-item">
                <div class="service-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <p>Bantuan</p>
            </a>

            <a href="../gemincoffe/about.php" class="service-item">
                <div class="service-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <p>Tentang Kami</p>
            </a>

        </div>

    </section>

    <!-- INFORMASI MEMBER -->
    <section class="member-section">

        <div class="member-icon">
            <i class="fas fa-crown"></i>
        </div>

        <div class="member-info">
            <h3>Member Gemin Coffee</h3>
            <p>
                Terima kasih telah menjadi bagian dari Gemin Coffee.
                Nikmati berbagai pilihan kopi terbaik kami.
            </p>
        </div>

    </section>

    <!-- VIDEO -->
    <section class="account-section video-section" id="video">

        <div class="section-heading">
            <h3>Video Gemin Coffee</h3>
        </div>

        <div class="empty-video">
            <i class="fas fa-video"></i>
            <p>Belum ada video yang tersedia.</p>
        </div>

    </section>

    <footer class="account-footer">
        <p>© <?= date('Y') ?> Gemin Coffee. All Rights Reserved.</p>
    </footer>

</div>

</body>
</html>
