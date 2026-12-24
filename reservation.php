
<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Koneksi database
include 'admin/koneksi.php';

// DAFTAR MENU RESERVASI
$menu = [
    "Hot Coffee" => [
        ["nama"=>"Espresso","harga"=>18000,"gambar"=>"https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=500"],
        ["nama"=>"Cappuccino","harga"=>25000,"gambar"=>"https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=500"],
        ["nama"=>"Cafe Latte","harga"=>27000,"gambar"=>"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=500"]
    ],
    "Cold Coffee" => [
        ["nama"=>"Iced Americano","harga"=>22000,"gambar"=>"https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=500"],
        ["nama"=>"Iced Caramel Latte","harga"=>30000,"gambar"=>"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=500"],
        ["nama"=>"Iced Mocha","harga"=>28000,"gambar"=>"https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=500"]
    ],
    "Dessert" => [
        ["nama"=>"Chocolate Brownies","harga"=>22000,"gambar"=>"https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=500"],
        ["nama"=>"Cheesecake","harga"=>28000,"gambar"=>"https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=500"],
        ["nama"=>"Chocolate Cake","harga"=>25000,"gambar"=>"https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=500"]
    ],
    "Bakery & Roti" => [
        ["nama"=>"Butter Croissant","harga"=>18000,"gambar"=>"https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500"],
        ["nama"=>"Chocolate Bread","harga"=>16000,"gambar"=>"https://images.unsplash.com/photo-1509440159596-0249088772ff?w=500"]
    ]
];

$error = "";
$pesanBerhasil = false;
$total = 0;
$detailPesanan = [];

// PROSES RESERVASI
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_SESSION['user']['id'])) {

        $error = "Silakan login terlebih dahulu sebelum melakukan reservasi.";

    } else {

        $userId = (int) $_SESSION['user']['id'];
        $nama = trim($_POST['nama'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $tanggal = $_POST['tanggal'] ?? '';
        $waktu = $_POST['waktu'] ?? '';
        $jumlahOrang = filter_var($_POST['jumlah_orang'] ?? 0, FILTER_VALIDATE_INT);
        $catatan = trim($_POST['catatan'] ?? '');
        $pesanan = $_POST['jumlah_menu'] ?? [];

        foreach ($menu as $kategori => $daftar) {
            foreach ($daftar as $index => $item) {

                $jumlah = filter_var(
                    $pesanan[$kategori][$index] ?? 0,
                    FILTER_VALIDATE_INT
                );

                if ($jumlah === false || $jumlah < 0) {
                    $jumlah = 0;
                }

                if ($jumlah > 0) {

                    $subtotal = $item['harga'] * $jumlah;
                    $total += $subtotal;

                    $detailPesanan[] = [
                        'nama' => $item['nama'],
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal
                    ];
                }
            }
        }

        if (
            $nama === '' ||
            $telepon === '' ||
            $tanggal === '' ||
            $waktu === '' ||
            $jumlahOrang === false ||
            $jumlahOrang < 1
        ) {

            $error = "Mohon lengkapi seluruh data reservasi dengan benar.";

        } elseif (count($detailPesanan) === 0) {

            $error = "Silakan pilih minimal satu makanan atau minuman.";

        } else {

            $detailJson = json_encode($detailPesanan, JSON_UNESCAPED_UNICODE);
            $status = "Menunggu Konfirmasi";

            $query = "INSERT INTO reservasi
                (user_id, nama, telepon, tanggal, waktu, jumlah_orang,
                catatan, detail_pesanan, total, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $query);

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "issssissds",
                    $userId,
                    $nama,
                    $telepon,
                    $tanggal,
                    $waktu,
                    $jumlahOrang,
                    $catatan,
                    $detailJson,
                    $total,
                    $status
                );

                if (mysqli_stmt_execute($stmt)) {
                    $pesanBerhasil = true;
                } else {
                    $error = "Reservasi gagal disimpan: " . mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);

            } else {
                $error = "Query gagal: " . mysqli_error($conn);
            }
        }
    }
}

// JUMLAH KERANJANG UNTUK NAVBAR
$total_item = isset($_SESSION['keranjang'])
    ? array_sum($_SESSION['keranjang'])
    : 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservation - Gemin Coffee</title>

    <!-- CSS TEMPLATE GEMIN COFFEE -->
    <link href="css/style.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* DESAIN FORM RESERVASI */
        .reservation-content {
            font-family: 'Poppins', sans-serif;
            color: #38251b;
        }

        .reservation-content .form-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .reservation-content .form-card h3 {
            margin-bottom: 20px;
            color: #4b2e20;
            font-weight: 600;
        }

        .reservation-content .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .reservation-content .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .reservation-content .form-group input,
        .reservation-content .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }

        .reservation-content .form-group textarea {
            resize: vertical;
            min-height: 90px;
        }

        .reservation-content .menu-category {
            margin-bottom: 30px;
        }

        .reservation-content .menu-category h3 {
            margin-bottom: 15px;
            color: #6b422d;
        }

        .reservation-content .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .reservation-content .menu-item {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }

        .reservation-content .menu-item img {
            width: 100%;
            height: 155px;
            object-fit: cover;
        }

        .reservation-content .menu-info {
            padding: 13px;
        }

        .reservation-content .menu-info h4 {
            font-size: 15px;
            margin-bottom: 5px;
            color: #38251b;
        }

        .reservation-content .price {
            color: #a05b30;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .reservation-content .menu-info input {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        /* TOTAL PEMESANAN */
        .reservation-content .total-card {
            background: #f7f3ef;
            border: 1px solid #e6d8cd;
            padding: 20px;
            border-radius: 12px;
            margin-top: 15px;
            margin-bottom: 25px;
        }

        .reservation-content .total-card h3 {
            margin-bottom: 10px;
            color: #4b2e20;
        }

        .reservation-content .total-price {
            color: #a05b30;
            font-size: 25px;
            font-weight: 700;
        }

        .reservation-content .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #6b422d;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .reservation-content .submit-btn:hover {
            background: #4b2e20;
        }

        .reservation-content .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .reservation-content .error {
            background: #ffe5e5;
            color: #a50000;
        }

        .reservation-content .success {
            background: #e3f6e8;
            color: #17652a;
        }

        .reservation-content .success a {
            color: #17652a;
            font-weight: bold;
        }

        @media(max-width:700px) {
            .reservation-content .form-grid,
            .reservation-content .menu-grid {
                grid-template-columns: 1fr;
            }

            .reservation-content .form-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR SAMA DENGAN MENU.PHP -->
<div class="container-fluid p-0 nav-bar">

    <nav class="navbar navbar-expand-lg bg-none navbar-dark py-3">

        <a href="index.php" class="navbar-brand px-lg-4 m-0">
            <h1 class="m-0 display-4 text-uppercase text-white">
                GEMIN COFFE
            </h1>
        </a>

        <button type="button"
                class="navbar-toggler"
                data-toggle="collapse"
                data-target="#navbarCollapse">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">

            <div class="navbar-nav ml-auto p-4">

                <a href="index.php" class="nav-item nav-link">
                    Home
                </a>

                <a href="about.php" class="nav-item nav-link">
                    About
                </a>

                <a href="service.php" class="nav-item nav-link">
                    Service
                </a>

                <a href="contact.php" class="nav-item nav-link">
                    Contact
                </a>

                <a href="menu.php" class="nav-item nav-link">
                    Menu
                </a>
                
                <a href="menu.php" class="nav-item nav-link">Reservation

                </a>

            </div>
        </div>
    </nav>
</div>


<!-- HEADER RESERVASI -->
<div class="container-fluid page-header mb-5 position-relative overlay-bottom">

    <div class="d-flex flex-column align-items-center justify-content-center"
         style="min-height: 400px">

        <h1 class="display-4 text-white text-uppercase">
            RESERVATION
        </h1>

        <div class="d-inline-flex mb-lg-5">

            <p class="m-0 text-white">
                <a class="text-white" href="index.php">Beranda</a>
            </p>

            <p class="m-0 text-white px-2">/</p>

            <p class="m-0 text-white">Reservation</p>

        </div>
    </div>
</div>


<!-- ISI RESERVASI -->
<div class="container reservation-content">

    <div class="text-center mb-5">

        <h4 class="text-primary text-uppercase"
            style="letter-spacing: 5px;">
            Table Reservation
        </h4>

        <h1 class="display-4">
            Reservasi Meja
        </h1>

        <p>
            Nikmati waktu santai bersama kopi favorit di Gemin Coffee.
        </p>

    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($pesanBerhasil): ?>
        <div class="alert success">
            <strong>Reservasi berhasil dikirim!</strong>
            <p>Terima kasih. Reservasi Anda sedang menunggu konfirmasi dari admin.</p>
            <p>
                <a href="../user/profil.php">Lihat Reservasi Saya</a>
            </p>
        </div>
    <?php endif; ?>


    <form method="POST">

        <!-- INFORMASI RESERVASI -->
        <div class="form-card">

            <h3>Informasi Reservasi</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap</label>

                    <input type="text"
                           name="nama"
                           required
                           value="<?= htmlspecialchars($_POST['nama'] ?? ($_SESSION['user']['nama'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>

                    <input type="tel"
                           name="telepon"
                           required
                           value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Tanggal Reservasi</label>

                    <input type="date"
                           name="tanggal"
                           min="<?= date('Y-m-d') ?>"
                           required
                           value="<?= htmlspecialchars($_POST['tanggal'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Waktu Reservasi</label>

                    <input type="time"
                           name="waktu"
                           required
                           value="<?= htmlspecialchars($_POST['waktu'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Jumlah Orang</label>

                    <input type="number"
                           name="jumlah_orang"
                           min="1"
                           required
                           value="<?= htmlspecialchars($_POST['jumlah_orang'] ?? '1') ?>">
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>

                    <textarea name="catatan"
                              placeholder="Contoh: meja dekat jendela"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
                </div>

            </div>
        </div>


        <!-- PILIH MAKANAN DAN MINUMAN -->
        <div class="form-card">

            <h3>Pilih Makanan dan Minuman</h3>

            <?php foreach ($menu as $kategori => $daftar): ?>

                <div class="menu-category">

                    <h3><?= htmlspecialchars($kategori) ?></h3>

                    <div class="menu-grid">

                        <?php foreach ($daftar as $index => $item): ?>

                            <div class="menu-item">

                                <img src="<?= htmlspecialchars($item['gambar']) ?>"
                                     alt="<?= htmlspecialchars($item['nama']) ?>">

                                <div class="menu-info">

                                    <h4>
                                        <?= htmlspecialchars($item['nama']) ?>
                                    </h4>

                                    <div class="price">
                                        Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                    </div>

                                    <label>Jumlah Pesanan</label>

                                    <input
                                        type="number"
                                        class="jumlah-menu"
                                        name="jumlah_menu[<?= htmlspecialchars($kategori) ?>][<?= $index ?>]"
                                        min="0"
                                        value="<?= htmlspecialchars($_POST['jumlah_menu'][$kategori][$index] ?? '0') ?>"
                                        data-price="<?= $item['harga'] ?>"
                                    >

                                </div>
                            </div>

                        <?php endforeach; ?>

                    </div>
                </div>

            <?php endforeach; ?>


            <!-- TOTAL PEMESANAN -->
            <div class="total-card">

                <h3>Total Pemesanan</h3>

                <p>
                    Total harga makanan dan minuman yang kamu pilih:
                </p>

                <div class="total-price" id="totalPemesanan">
                    Rp 0
                </div>

            </div>

        </div>


        <button type="submit" class="submit-btn">
            <i class="fa fa-calendar-check mr-2"></i>
            Kirim Reservasi
        </button>

    </form>

</div>


<!-- FOOTER TEMPLATE -->
<div class="container-fluid footer text-white mt-5 pt-5 px-0 position-relative overlay-top">

    <div class="container text-center py-5">

        <h1 class="text-uppercase text-white mb-3">
            GEMIN COFFEE
        </h1>

        <p class="mb-2">
            Pilihan Biji Kopi Berkualitas
        </p>

        <p class="m-0">
            © <?= date('Y') ?> Gemin Coffee. All Rights Reserved.
        </p>

    </div>

</div>


<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

<script>
// HITUNG TOTAL PEMESANAN OTOMATIS
function hitungTotal() {

    let total = 0;

    const inputMenu = document.querySelectorAll('.jumlah-menu');

    inputMenu.forEach(function(input) {

        let jumlah = parseInt(input.value) || 0;
        let harga = parseInt(input.dataset.price) || 0;

        if (jumlah < 0) {
            jumlah = 0;
        }

        total += jumlah * harga;
    });

    document.getElementById('totalPemesanan').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}

// HITUNG SAAT JUMLAH MENU DIUBAH
document.querySelectorAll('.jumlah-menu').forEach(function(input) {

    input.addEventListener('input', hitungTotal);

});

// HITUNG TOTAL SAAT HALAMAN DIBUKA
hitungTotal();
</script>

</body>
</html>
