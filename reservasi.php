
<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: index.php");
    exit();
}

include 'koneksi.php';

// Pilihan status reservasi
$daftarStatus = [
    "Menunggu Konfirmasi",
    "Dikonfirmasi",
    "Ditolak",
    "Selesai"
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
            "UPDATE reservasi SET status = ? WHERE id = ?"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $statusBaru, $id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["pesan_reservasi"] = "Status reservasi berhasil diperbarui.";
                $_SESSION["jenis_pesan_reservasi"] = "success";
            } else {
                $_SESSION["pesan_reservasi"] = "Gagal memperbarui status reservasi.";
                $_SESSION["jenis_pesan_reservasi"] = "error";
            }

            mysqli_stmt_close($stmt);

            header("Location: reservasi.php");
            exit();

        } else {
            $pesan = "Terjadi kesalahan saat memproses perubahan status.";
            $jenisPesan = "error";
        }
    }
}

// Pesan setelah perubahan status
if (isset($_SESSION["pesan_reservasi"])) {
    $pesan = $_SESSION["pesan_reservasi"];
    $jenisPesan = $_SESSION["jenis_pesan_reservasi"];

    unset($_SESSION["pesan_reservasi"]);
    unset($_SESSION["jenis_pesan_reservasi"]);
}

// Mengambil data reservasi
$query = mysqli_query($conn, "SELECT * FROM reservasi ORDER BY id DESC");

$totalReservasi = 0;
$dataReservasi = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $dataReservasi[] = $row;
    }

    $totalReservasi = count($dataReservasi);
}

function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Reservasi | Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .detail-menu {
            min-width: 180px;
            line-height: 1.8;
            font-size: 12px;
        }

        .detail-menu div {
            border-bottom: 1px solid #eee;
            padding: 4px 0;
        }

        .total-reservasi {
            font-weight: 600;
            color: #a56820;
            white-space: nowrap;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .product-table {
            min-width: 1250px;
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

        .status-ditolak {
            background: #ffe0e0;
            color: #bd3030;
        }

        .status-selesai {
            background: #e0e9ff;
            color: #3158a5;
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

            <a href="pesanan.php" class="menu-link">
                <i class="fas fa-shopping-bag"></i> Pesanan
            </a>

            <a href="reservasi.php" class="menu-link active">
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
                <span class="topbar-subtitle">GEMIN COFFEE MANAGEMENT</span>
                <h1>Data Reservasi</h1>
                <p>Kelola informasi reservasi pelanggan Gemin Coffee.</p>
            </div>
        </div>

        <!-- PESAN NOTIFIKASI -->
        <?php if ($pesan !== ""): ?>
            <div class="alert-message <?php echo $jenisPesan === 'success' ? 'alert-success' : 'alert-error'; ?>">
                <i class="fas <?php echo $jenisPesan === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon brown">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div class="stat-info">
                    <span>Total Reservasi</span>
                    <h2><?php echo $totalReservasi; ?></h2>
                    <small>Reservasi tercatat</small>
                </div>
            </div>

        </section>

        <!-- TABEL RESERVASI -->
        <section class="content-card">

            <div class="card-heading">
                <div>
                    <span class="section-subtitle">DATA RESERVASI</span>
                    <h2>Daftar Reservasi</h2>
                    <p>Informasi reservasi meja dan pesanan pelanggan.</p>
                </div>
            </div>

            <?php if (!$query): ?>

                <p>Gagal mengambil data reservasi:
                    <?php echo htmlspecialchars(mysqli_error($conn)); ?>
                </p>

            <?php else: ?>

            <div class="table-responsive">

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA PELANGGAN</th>
                            <th>TELEPON</th>
                            <th>TANGGAL</th>
                            <th>WAKTU</th>
                            <th>JUMLAH ORANG</th>
                            <th>CATATAN</th>
                            <th>DETAIL MENU</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalReservasi > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataReservasi as $reservasi): ?>

                            <?php
                            $statusClass = 'status-menunggu';

                            if ($reservasi['status'] === 'Dikonfirmasi') {
                                $statusClass = 'status-dikonfirmasi';
                            } elseif ($reservasi['status'] === 'Ditolak') {
                                $statusClass = 'status-ditolak';
                            } elseif ($reservasi['status'] === 'Selesai') {
                                $statusClass = 'status-selesai';
                            }
                            ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($reservasi['nama']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($reservasi['telepon']); ?>
                                </td>

                                <td>
                                    <?php echo date('d-m-Y', strtotime($reservasi['tanggal'])); ?>
                                </td>

                                <td>
                                    <?php echo date('H:i', strtotime($reservasi['waktu'])); ?>
                                </td>

                                <td>
                                    <?php echo (int)$reservasi['jumlah_orang']; ?> orang
                                </td>

                                <td>
                                    <?php
                                    echo !empty($reservasi['catatan'])
                                        ? htmlspecialchars($reservasi['catatan'])
                                        : '-';
                                    ?>
                                </td>

                                <td>
                                    <div class="detail-menu">

                                        <?php
                                        $detail = json_decode(
                                            $reservasi['detail_pesanan'],
                                            true
                                        );

                                        if (is_array($detail) && count($detail) > 0):
                                            foreach ($detail as $item):
                                        ?>

                                            <div>
                                                <?php echo htmlspecialchars($item['nama'] ?? 'Menu'); ?>
                                                x <?php echo (int)($item['jumlah'] ?? 0); ?>
                                                <br>
                                                <small>
                                                    <?php echo rupiah($item['subtotal'] ?? 0); ?>
                                                </small>
                                            </div>

                                        <?php
                                            endforeach;
                                        else:
                                        ?>

                                            Detail tidak tersedia

                                        <?php endif; ?>

                                    </div>
                                </td>

                                <td class="total-reservasi">
                                    <?php echo rupiah($reservasi['total']); ?>
                                </td>

                                <td>
                                    <span class="status-label <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($reservasi['status']); ?>
                                    </span>
                                </td>

                                <td>

                                    <form method="POST" action="reservasi.php" class="status-form">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo (int)$reservasi['id']; ?>"
                                        >

                                        <select name="status" class="status-select" required>

                                            <?php foreach ($daftarStatus as $status): ?>

                                                <option
                                                    value="<?php echo htmlspecialchars($status); ?>"
                                                    <?php echo $reservasi['status'] === $status ? 'selected' : ''; ?>
                                                >
                                                    <?php echo htmlspecialchars($status); ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button type="submit" name="ubah_status" class="btn-status">
                                            <i class="fas fa-save"></i> Simpan Status
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="11" class="empty-data">
                                <i class="fas fa-calendar-times"></i>
                                <strong>Belum Ada Reservasi</strong>
                                <span>Data reservasi akan muncul di halaman ini.</span>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Total <?php echo $totalReservasi; ?> reservasi tercatat.
            </div>

            <?php endif; ?>

        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Gemin Coffee. All Rights Reserved.
        </footer>

    </main>

</div>

</body>
</html>
