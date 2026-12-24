<?php
session_start();

// Koneksi database
require_once __DIR__ . '/../admin/koneksi.php';

// DAFTAR PRODUK (HARUS SAMA DENGAN MENU.PHP)
$produk = [
    [
        "nama" => "Arabica Gayo",
        "jenis" => "Arabica",
        "asal" => "Aceh, Gayo",
        "roast" => "Medium Roast",
        "berat" => "250 Gram",
        "harga" => 85000,
        "gambar" => "https://images.unsplash.com/photo-1559525839-b184a4d698c7?w=600"
    ],
    [
        "nama" => "Arabica Toraja",
        "jenis" => "Arabica",
        "asal" => "Sulawesi Selatan",
        "roast" => "Medium Roast",
        "berat" => "250 Gram",
        "harga" => 90000,
        "gambar" => "https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600"
    ],
    [
        "nama" => "Arabica Kintamani",
        "jenis" => "Arabica",
        "asal" => "Bali",
        "roast" => "Light Roast",
        "berat" => "250 Gram",
        "harga" => 88000,
        "gambar" => "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600"
    ],
    [
        "nama" => "Robusta Lampung",
        "jenis" => "Robusta",
        "asal" => "Lampung",
        "roast" => "Dark Roast",
        "berat" => "250 Gram",
        "harga" => 65000,
        "gambar" => "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600"
    ],
    [
        "nama" => "Liberica Riau",
        "jenis" => "Liberica",
        "asal" => "Riau",
        "roast" => "Medium Roast",
        "berat" => "250 Gram",
        "harga" => 95000,
        "gambar" => "https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600"
    ],
    [
        "nama" => "Excelsa Java",
        "jenis" => "Excelsa",
        "asal" => "Jawa",
        "roast" => "Medium Roast",
        "berat" => "250 Gram",
        "harga" => 92000,
        "gambar" => "https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=600"
    ]
];

// INISIALISASI KERANJANG
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$pesan = "";
$jenis_pesan = "info";

// Menampilkan pesan setelah pesanan berhasil disimpan
if (isset($_SESSION['checkout_success'])) {
    $pesan = $_SESSION['checkout_success'];
    $jenis_pesan = "success";
    unset($_SESSION['checkout_success']);
}

// PROSES MENGHAPUS PRODUK
if (isset($_POST['hapus_produk'])) {
    $id = filter_var($_POST['hapus_id'] ?? null, FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null && isset($_SESSION['keranjang'][$id])) {
        unset($_SESSION['keranjang'][$id]);
    }

    header("Location: checkout.php");
    exit;
}

// PROSES UPDATE JUMLAH PRODUK
if (isset($_POST['update_keranjang']) || isset($_POST['konfirmasi'])) {
    foreach ($_POST['jumlah'] ?? [] as $id => $jumlah) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $jumlah = filter_var($jumlah, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || !isset($produk[$id])) {
            continue;
        }

        if ($jumlah === false || $jumlah === null || $jumlah < 1) {
            $jumlah = 1;
        }

        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id] = $jumlah;
        }
    }
}

// HITUNG TOTAL PEMBELIAN
$total = 0;
$jumlah_item = 0;

foreach ($_SESSION['keranjang'] as $id => $jumlah) {
    if (!isset($produk[$id])) {
        continue;
    }

    $subtotal = $produk[$id]['harga'] * (int) $jumlah;
    $total += $subtotal;
    $jumlah_item += (int) $jumlah;
}

// PROSES KONFIRMASI PESANAN
if (isset($_POST['konfirmasi'])) {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $pembayaran = $_POST['pembayaran'] ?? '';

    if (!isset($_SESSION['user']['id'])) {
        $pesan = "Silakan login sebagai pelanggan terlebih dahulu sebelum melakukan pemesanan.";
        $jenis_pesan = "danger";
    } elseif (empty($_SESSION['keranjang'])) {
        $pesan = "Keranjang belanja masih kosong.";
        $jenis_pesan = "danger";
    } elseif (
        $nama === '' ||
        $telepon === '' ||
        $alamat === '' ||
        !in_array($pembayaran, ['Transfer Bank', 'COD'], true)
    ) {
        $pesan = "Mohon lengkapi seluruh informasi pesanan.";
        $jenis_pesan = "danger";
    } else {
        $user_id = (int) $_SESSION['user']['id'];
        $detail = [];

        foreach ($_SESSION['keranjang'] as $id => $jumlah) {
            if (!isset($produk[$id])) {
                continue;
            }

            $item = $produk[$id];
            $jumlah = (int) $jumlah;

            $detail[] = [
                'nama' => $item['nama'],
                'jenis' => $item['jenis'],
                'asal' => $item['asal'],
                'roast' => $item['roast'],
                'berat' => $item['berat'],
                'harga' => $item['harga'],
                'jumlah' => $jumlah,
                'subtotal' => $item['harga'] * $jumlah
            ];
        }

        $detail_produk = json_encode($detail, JSON_UNESCAPED_UNICODE);
        $status = "Menunggu Konfirmasi";

        // Simpan pesanan ke tabel pesanan
        $sql = "INSERT INTO pesanan
                (user_id, nama, telepon, alamat, pembayaran, detail_produk, total, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "isssssds",
                $user_id,
                $nama,
                $telepon,
                $alamat,
                $pembayaran,
                $detail_produk,
                $total,
                $status
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['keranjang'] = [];
                $_SESSION['checkout_success'] =
                    "Pesanan berhasil disimpan! Total pembayaran: Rp " .
                    number_format($total, 0, ',', '.');

                mysqli_stmt_close($stmt);
                header("Location: checkout.php");
                exit;
            } else {
                error_log("Gagal menyimpan pesanan: " . mysqli_stmt_error($stmt));
                $pesan = "Pesanan gagal disimpan. Silakan coba kembali.";
                $jenis_pesan = "danger";
            }

            mysqli_stmt_close($stmt);
        } else {
            error_log("Query pesanan gagal: " . mysqli_error($conn));
            $pesan = "Terjadi kesalahan saat menyimpan pesanan.";
            $jenis_pesan = "danger";
        }
    }
}

// JUMLAH PRODUK DI KERANJANG
$total_item = array_sum($_SESSION['keranjang']);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - Gemin Coffee</title>

    <!-- CSS TEMPLATE -->
    <link href="css/style.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body>

<!-- NAVBAR -->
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

                <a href="menu.php" class="nav-item nav-link active">
                    Menu
                </a>

                 <a href="menu.php" class="nav-item nav-link">Reservation</a>

                <a href="checkout.php" class="nav-item nav-link active">

                    <i class="fa fa-shopping-cart mr-1"></i>

                    Keranjang (<?php echo $total_item; ?>)

                </a>

            </div>

        </div>

    </nav>

</div>


<!-- HEADER CHECKOUT -->
<div class="container-fluid page-header mb-5 position-relative overlay-bottom">

    <div class="d-flex flex-column align-items-center justify-content-center"
         style="min-height: 400px">

        <h1 class="display-4 text-white text-uppercase">
            CHECKOUT
        </h1>

        <div class="d-inline-flex mb-lg-5">

            <p class="m-0 text-white">
                <a class="text-white" href="index.php">beranda</a>
            </p>

            <p class="m-0 text-white px-2">/</p>

            <p class="m-0 text-white">checkout</p>

        </div>

    </div>

</div>


<!-- KONTEN CHECKOUT -->
<div class="container-fluid pt-5 pb-5">

    <div class="container">

        <div class="section-title">

            <h4 class="text-primary text-uppercase"
                style="letter-spacing: 5px;">

                Shopping Cart

            </h4>

            <h1 class="display-4">
                Keranjang Belanja
            </h1>

            <p class="mt-3">
                Periksa kembali produk pilihanmu sebelum melakukan pemesanan.
            </p>

        </div>


        <!-- PESAN -->
        <?php if ($pesan != ""): ?>

            <div class="alert alert-<?php echo $jenis_pesan; ?>">

                <?php echo htmlspecialchars($pesan); ?>

            </div>

        <?php endif; ?>


        <?php if (empty($_SESSION['keranjang'])): ?>

            <div class="text-center py-5">

                <i class="fa fa-shopping-cart fa-4x text-primary mb-4"></i>

                <h3>Keranjang Belanja Kosong</h3>

                <p>Silakan pilih produk kopi terlebih dahulu.</p>

                <a href="menu.php" class="btn-coffee">
                    Kembali ke Menu
                </a>

            </div>

        <?php else: ?>


        <!-- TABEL KERANJANG -->
        <div class="table-responsive">

            <table class="table table-bordered text-center">

                <thead style="background: #33211d; color: white;">

                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($_SESSION['keranjang'] as $id => $jumlah): ?>

                        <?php if (!isset($produk[$id])) continue; ?>

                        <?php
                            $item = $produk[$id];
                            $subtotal = $item['harga'] * $jumlah;
                        ?>

                        <tr>

                            <td class="text-left">

                                <div class="d-flex align-items-center">

                                    <img
                                        src="<?php echo htmlspecialchars($item['gambar']); ?>"
                                        alt="<?php echo htmlspecialchars($item['nama']); ?>"
                                        style="width:75px;height:75px;object-fit:cover;"
                                        class="mr-3"
                                    >

                                    <div>

                                        <strong>
                                            <?php echo htmlspecialchars($item['nama']); ?>
                                        </strong>

                                        <p class="mb-0 small">
                                            <?php echo htmlspecialchars($item['berat']); ?>
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td>
                                Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                            </td>

                            <td style="min-width:100px;">

                                <input
                                    type="number"
                                    class="form-control jumlah-produk"
                                    data-id="<?php echo $id; ?>"
                                    data-harga="<?php echo $item['harga']; ?>"
                                    value="<?php echo $jumlah; ?>"
                                    min="1"
                                >

                            </td>

                            <td class="subtotal">

                                Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>

                            </td>

                            <td>

                                <form method="POST" action="checkout.php">

                                    <input type="hidden"
                                           name="hapus_id"
                                           value="<?php echo $id; ?>">

                                    <button type="submit"
                                            name="hapus_produk"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus produk ini dari keranjang?')">

                                        <i class="fa fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>


        <!-- UPDATE KERANJANG -->
        <form method="POST" action="checkout.php" id="updateForm">

            <?php foreach ($_SESSION['keranjang'] as $id => $jumlah): ?>

                <input type="hidden"
                       name="jumlah[<?php echo $id; ?>]"
                       id="update-<?php echo $id; ?>"
                       value="<?php echo $jumlah; ?>">

            <?php endforeach; ?>

            <button type="submit"
                    name="update_keranjang"
                    class="btn btn-secondary">

                <i class="fa fa-sync mr-2"></i>
                Perbarui Keranjang

            </button>

        </form>


        <hr class="my-5">


        <!-- INFORMASI PELANGGAN DAN TOTAL -->
        <div class="row">

            <div class="col-lg-7 mb-4">

                <div class="p-4 border">

                    <h4 class="mb-4">
                        Informasi Pelanggan
                    </h4>

                    <form method="POST"
                          action="checkout.php"
                          id="checkoutForm">

                        <!-- DATA JUMLAH PRODUK -->
                        <?php foreach ($_SESSION['keranjang'] as $id => $jumlah): ?>

                            <input
                                type="hidden"
                                name="jumlah[<?php echo $id; ?>]"
                                id="checkout-<?php echo $id; ?>"
                                value="<?php echo $jumlah; ?>"
                            >

                        <?php endforeach; ?>


                        <div class="form-group">

                            <label>Nama Lengkap</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   required>

                        </div>


                        <div class="form-group">

                            <label>Nomor Telepon</label>

                            <input type="tel"
                                   name="telepon"
                                   class="form-control"
                                   placeholder="Masukkan nomor telepon"
                                   required>

                        </div>


                        <div class="form-group">

                            <label>Alamat Pengiriman</label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Masukkan alamat lengkap"
                                      required></textarea>

                        </div>


                        <div class="form-group">

                            <label>Metode Pembayaran</label>

                            <select name="pembayaran"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Pilih Pembayaran
                                </option>

                                <option value="Transfer Bank">
                                    Transfer Bank
                                </option>

                                <option value="COD">
                                    Bayar di Tempat (COD)
                                </option>

                            </select>

                        </div>


                        <button type="submit"
                                name="konfirmasi"
                                class="btn-coffee btn-block mt-4">

                            <i class="fa fa-check-circle mr-2"></i>

                            Konfirmasi Pesanan

                        </button>

                    </form>

                </div>

            </div>


            <!-- RINGKASAN PEMBAYARAN -->
            <div class="col-lg-5">

                <div class="p-4 border">

                    <h4 class="mb-4">
                        Ringkasan Pesanan
                    </h4>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Jumlah Produk</span>

                        <strong>
                            <?php echo $jumlah_item; ?> Item
                        </strong>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <h5>Total Pembayaran</h5>

                        <h5 class="product-price" id="total">

                            Rp <?php echo number_format($total, 0, ',', '.'); ?>

                        </h5>

                    </div>

                    <a href="menu.php"
                       class="btn btn-secondary btn-block mt-4">

                        <i class="fa fa-arrow-left mr-2"></i>

                        Tambah Produk Lain

                    </a>

                </div>

            </div>

        </div>

        <?php endif; ?>

    </div>

</div>


<!-- FOOTER -->
<div class="container-fluid footer text-white mt-5 pt-5 px-0 position-relative overlay-top">

    <div class="container text-center py-5">

        <h1 class="text-uppercase text-white mb-3">
            GEMIN COFFEE
        </h1>

        <p class="mb-2">
            Pilihan Biji Kopi Berkualitas
        </p>

        <p class="m-0">
            © 2026 Gemin Coffee. All Rights Reserved.
        </p>

    </div>

</div>


<!-- JAVASCRIPT -->
<script>

function formatRupiah(angka) {

    return 'Rp ' + angka.toLocaleString('id-ID');

}

function hitungTotal() {

    let total = 0;

    document.querySelectorAll('.jumlah-produk').forEach(function(input) {

        let harga = parseInt(input.dataset.harga);
        let jumlah = parseInt(input.value);

        if (isNaN(jumlah) || jumlah < 1) {
            jumlah = 1;
            input.value = 1;
        }

        let subtotal = harga * jumlah;

        total += subtotal;

        let baris = input.closest('tr');

        baris.querySelector('.subtotal').textContent =
            formatRupiah(subtotal);

        let id = input.dataset.id;

        document.getElementById('update-' + id).value = jumlah;

        document.getElementById('checkout-' + id).value = jumlah;

    });

    document.getElementById('total').textContent =
        formatRupiah(total);

}

// HITUNG OTOMATIS SAAT JUMLAH DIUBAH
document.querySelectorAll('.jumlah-produk').forEach(function(input) {

    input.addEventListener('input', hitungTotal);

});

</script>


<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

</body>

</html>
