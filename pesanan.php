
<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: index.php");
    exit();
}

include 'koneksi.php';

// PILIHAN STATUS PESANAN
$daftarStatus = [
    "Menunggu Konfirmasi",
    "Dikonfirmasi",
    "Diproses",
    "Dikirim",
    "Selesai",
    "Dibatalkan"
];

$pesan = "";
$jenisPesan = "";

// PROSES PERUBAHAN STATUS
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ubah_status"])) {

    $id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
    $statusBaru = $_POST["status"] ?? "";

    if (!$id || !in_array($statusBaru, $daftarStatus, true)) {

        $pesan = "Data perubahan status tidak valid.";
        $jenisPesan = "error";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pesanan SET status = ? WHERE id = ?"
        );

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "si", $statusBaru, $id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["pesan_pesanan"] = "Status pesanan berhasil diperbarui.";
                $_SESSION["jenis_pesan_pesanan"] = "success";
            } else {
                $_SESSION["pesan_pesanan"] = "Gagal memperbarui status pesanan.";
                $_SESSION["jenis_pesan_pesanan"] = "error";
            }

            mysqli_stmt_close($stmt);

            header("Location: pesanan.php");
            exit();

        } else {
            $pesan = "Terjadi kesalahan saat memproses perubahan status.";
            $jenisPesan = "error";
        }
    }
}

// NOTIFIKASI
if (isset($_SESSION["pesan_pesanan"])) {

    $pesan = $_SESSION["pesan_pesanan"];
    $jenisPesan = $_SESSION["jenis_pesan_pesanan"];

    unset($_SESSION["pesan_pesanan"]);
    unset($_SESSION["jenis_pesan_pesanan"]);
}

// AMBIL DATA PESANAN
$query = mysqli_query(
    $conn,
    "SELECT * FROM pesanan ORDER BY id DESC"
);

$dataPesanan = [];
$totalPesanan = 0;

if ($query) {

    while ($row = mysqli_fetch_assoc($query)) {
        $dataPesanan[] = $row;
    }

    $totalPesanan = count($dataPesanan);
}

// FORMAT RUPIAH
function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

// FORMAT STATUS
function statusClass($status) {

    switch ($status) {

        case "Dikonfirmasi":
            return "status-dikonfirmasi";

        case "Diproses":
            return "status-diproses";

        case "Dikirim":
            return "status-dikirim";

        case "Selesai":
            return "status-selesai";

        case "Dibatalkan":
            return "status-ditolak";

        default:
            return "status-menunggu";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pesanan | Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        .table-responsive {
            overflow-x: auto;
        }

        .product-table {
            min-width: 1400px;
        }

        .detail-menu {
            min-width: 180px;
            line-height: 1.8;
            font-size: 12px;
        }

        .detail-menu div {
            border-bottom: 1px solid #eee;
            padding: 5px 0;
        }

        .total-pesanan {
            font-weight: 600;
            color: #a56820;
            white-space: nowrap;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 150px;
        }

        .status-select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            width: 100%;
        }

        .btn-status {
            border: none;
            padding: 8px 10px;
            border-radius: 6px;
            background: #a56820;
            color: white;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
        }

        .btn-status:hover {
            background: #80501b;
        }

        .status-label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff0d9;
            color: #a56820;
        }

        .status-dikonfirmasi {
            background: #d9f5e4;
            color: #187844;
        }

        .status-diproses {
            background: #e4e9ff;
            color: #4059a8;
        }

        .status-dikirim {
            background: #d9f0ff;
            color: #176b9b;
        }

        .status-selesai {
            background: #e0e9ff;
            color: #3158a5;
        }

        .status-ditolak {
            background: #ffe0e0;
            color: #bd3030;
        }

        .alert-message {
            padding: 13px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d9f5e4;
            color: #187844;
        }

        .alert-error {
            background: #ffe0e0;
            color: #bd3030;
        }

        .empty-data {
            text-align: center;
            padding: 35px !important;
        }

        .empty-data i {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
            color: #b9a18a;
        }

        .empty-data strong,
        .empty-data span {
            display: block;
        }

        .alamat-pelanggan {
            min-width: 160px;
            max-width: 220px;
            white-space: normal;
            line-height: 1.6;
        }

        .payment-info {
            white-space: nowrap;
        }

    </style>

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

            <a href="dashboard.php" class="menu-link">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="produk.php" class="menu-link">
                <i class="fas fa-box-open"></i> Produk
            </a>

            <a href="pesanan.php" class="menu-link active">
                <i class="fas fa-shopping-bag"></i> Pesanan
            </a>

            <a href="reservasi.php" class="menu-link">
                <i class="fas fa-calendar-check"></i> Reservasi
            </a>

            <a href="pelanggan.php" class="menu-link">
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


    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <span class="topbar-subtitle">
                    GEMIN COFFEE MANAGEMENT
                </span>

                <h1>Data Pesanan</h1>

                <p>
                    Kelola pesanan produk pelanggan Gemin Coffee.
                </p>
            </div>

        </div>


        <!-- NOTIFIKASI -->
        <?php if ($pesan !== ""): ?>

            <div class="alert-message <?= $jenisPesan === 'success' ? 'alert-success' : 'alert-error'; ?>">

                <i class="fas <?= $jenisPesan === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>

                <?= htmlspecialchars($pesan); ?>

            </div>

        <?php endif; ?>


        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">

                <div class="stat-icon brown">
                    <i class="fas fa-shopping-bag"></i>
                </div>

                <div class="stat-info">

                    <span>Total Pesanan</span>

                    <h2><?= $totalPesanan; ?></h2>

                    <small>Pesanan tercatat</small>

                </div>

            </div>

        </section>


        <!-- DAFTAR PESANAN -->
        <section class="content-card">

            <div class="card-heading">

                <div>
                    <span class="section-subtitle">DATA PESANAN</span>

                    <h2>Daftar Pesanan Pelanggan</h2>

                    <p>
                        Periksa detail pembelian dan konfirmasi status pesanan pelanggan.
                    </p>
                </div>

            </div>


            <?php if (!$query): ?>

                <p>
                    Gagal mengambil data pesanan:
                    <?= htmlspecialchars(mysqli_error($conn)); ?>
                </p>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="product-table">

                        <thead>

                            <tr>
                                <th>NO</th>
                                <th>ID PESANAN</th>
                                <th>NAMA PELANGGAN</th>
                                <th>TELEPON</th>
                                <th>ALAMAT</th>
                                <th>PEMBAYARAN</th>
                                <th>DETAIL PRODUK</th>
                                <th>TANGGAL</th>
                                <th>TOTAL</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php if ($totalPesanan > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPesanan as $pesanan): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <strong>
                                            #<?= (int)$pesanan['id']; ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($pesanan['nama'] ?? '-'); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($pesanan['telepon'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <div class="alamat-pelanggan">
                                            <?= htmlspecialchars($pesanan['alamat'] ?? '-'); ?>
                                        </div>
                                    </td>

                                    <td class="payment-info">
                                        <?= htmlspecialchars($pesanan['pembayaran'] ?? '-'); ?>
                                    </td>

                                    <td>

                                        <div class="detail-menu">

                                            <?php
                                            $detail = json_decode(
                                                $pesanan['detail_produk'] ?? '',
                                                true
                                            );

                                            if (is_array($detail) && count($detail) > 0):

                                                foreach ($detail as $item):

                                                    $namaProduk = $item['nama']
                                                        ?? $item['produk']
                                                        ?? $item['nama_produk']
                                                        ?? 'Produk';

                                                    $jumlahProduk = $item['jumlah']
                                                        ?? $item['qty']
                                                        ?? $item['quantity']
                                                        ?? 0;

                                                    $subtotalProduk = $item['subtotal']
                                                        ?? $item['total']
                                                        ?? 0;
                                            ?>

                                                <div>

                                                    <?= htmlspecialchars($namaProduk); ?>

                                                    x <?= (int)$jumlahProduk; ?>

                                                    <br>

                                                    <small>
                                                        <?= rupiah($subtotalProduk); ?>
                                                    </small>

                                                </div>

                                            <?php
                                                endforeach;

                                            else:
                                            ?>

                                                Detail produk tidak tersedia.

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                    <td>
                                        <?php
                                        if (!empty($pesanan['created_at'])) {
                                            echo date(
                                                'd-m-Y H:i',
                                                strtotime($pesanan['created_at'])
                                            );
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>

                                    <td class="total-pesanan">
                                        <?= rupiah($pesanan['total'] ?? 0); ?>
                                    </td>

                                    <td>

                                        <span class="status-label <?= statusClass($pesanan['status'] ?? ''); ?>">

                                            <?= htmlspecialchars($pesanan['status'] ?? 'Menunggu Konfirmasi'); ?>

                                        </span>

                                    </td>

                                    <td>

                                        <form method="POST"
                                              action="pesanan.php"
                                              class="status-form">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$pesanan['id']; ?>"
                                            >

                                            <select
                                                name="status"
                                                class="status-select"
                                                required
                                            >

                                                <?php foreach ($daftarStatus as $status): ?>

                                                    <option
                                                        value="<?= htmlspecialchars($status); ?>"
                                                        <?= ($pesanan['status'] ?? '') === $status ? 'selected' : ''; ?>
                                                    >
                                                        <?= htmlspecialchars($status); ?>
                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                            <button
                                                type="submit"
                                                name="ubah_status"
                                                class="btn-status"
                                            >

                                                <i class="fas fa-save"></i>
                                                Simpan Status

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="11" class="empty-data">

                                    <i class="fas fa-shopping-cart"></i>

                                    <strong>Belum Ada Pesanan</strong>

                                    <span>
                                        Pesanan pelanggan akan muncul di halaman ini.
                                    </span>

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <div class="table-footer">
                    Total <?= $totalPesanan; ?> pesanan tercatat.
                </div>

            <?php endif; ?>

        </section>


        <footer class="dashboard-footer">
            © <?= date('Y'); ?> Gemin Coffee. All Rights Reserved.
        </footer>

    </main>

</div>

</body>
</html>
