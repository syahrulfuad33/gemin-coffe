
<?php
session_start();

// DAFTAR PRODUK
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

// TAMBAHKAN PRODUK KE KERANJANG
if (isset($_POST['tambah_keranjang'])) {

    $id = filter_var($_POST['product_id'], FILTER_VALIDATE_INT);

    if ($id !== false && isset($produk[$id])) {

        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id]++;
        } else {
            $_SESSION['keranjang'][$id] = 1;
        }
    }

    header("Location: menu.php");
    exit;
}

// JUMLAH PRODUK DALAM KERANJANG
$total_item = array_sum($_SESSION['keranjang']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <title>Gemin Coffe - Coffe Beans</title>

    <meta content="width=device-width, initial-scale=1.0" name="viewport">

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

                 <a href="contact.php" class="nav-item nav-link">Contact</a>

                <a href="menu.php" class="nav-item nav-link active">
                    Menu
                </a>

                  <a href="menu.php" class="nav-item nav-link">Reservation</a>


                <!-- KERANJANG BELANJA -->
                <a href="checkout.php" class="nav-item nav-link">

                    <i class="fa fa-shopping-cart mr-1"></i>

                    Keranjang

                    <span class="badge badge-warning">
                        <?php echo $total_item; ?>
                    </span>

                </a>

            </div>

        </div>

    </nav>

</div>


<!-- HEADER MENU -->
<div class="container-fluid page-header mb-5 position-relative overlay-bottom">

    <div class="d-flex flex-column align-items-center justify-content-center"
         style="min-height: 400px">

        <h1 class="display-4 text-white text-uppercase">
            COFFE BEANS
        </h1>

        <div class="d-inline-flex mb-lg-5">

            <p class="m-0 text-white">
                <a class="text-white" href="index.php">
                    beranda
                </a>
            </p>

            <p class="m-0 text-white px-2">/</p>

            <p class="m-0 text-white">
                menu
            </p>

        </div>

    </div>

</div>


<!-- INTRO PRODUK -->
<div class="container-fluid pt-5">

    <div class="container">

        <div class="section-title">

            <h4 class="text-primary text-uppercase"
                style="letter-spacing: 5px;">

                Our Products

            </h4>

            <h1 class="display-4">
                Pilihan Biji Kopi Terbaik
            </h1>

            <p class="mt-3">

                Nikmati berbagai pilihan biji kopi berkualitas
                dari berbagai daerah di Indonesia. Temukan
                cita rasa kopi favoritmu bersama Gemin Coffee.

            </p>

        </div>


        <!-- DAFTAR PRODUK -->
        <div class="row">

            <?php foreach ($produk as $index => $item): ?>

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="product-card">

                        <img
                            src="<?php echo htmlspecialchars($item['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($item['nama']); ?>"
                        >

                        <div class="product-info">

                            <span class="product-type">

                                <?php echo htmlspecialchars($item['jenis']); ?>

                            </span>

                            <h4>

                                <?php echo htmlspecialchars($item['nama']); ?>

                            </h4>

                            <p class="product-detail">

                                <i class="fa fa-map-marker-alt mr-2"></i>

                                Asal:
                                <?php echo htmlspecialchars($item['asal']); ?>

                            </p>

                            <p class="product-detail">

                                <i class="fa fa-fire mr-2"></i>

                                <?php echo htmlspecialchars($item['roast']); ?>

                            </p>

                            <p class="product-detail">

                                <i class="fa fa-weight mr-2"></i>

                                <?php echo htmlspecialchars($item['berat']); ?>

                            </p>


                            <!-- HARGA PRODUK -->
                            <div class="d-flex align-items-center justify-content-between mt-3">

                                <span class="product-price">

                                    Rp
                                    <?php echo number_format($item['harga'], 0, ',', '.'); ?>

                                </span>

                            </div>


                            <!-- TOMBOL TAMBAH KE KERANJANG -->
                            <form action="menu.php" method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?php echo $index; ?>"
                                >

                                <button
                                    type="submit"
                                    name="tambah_keranjang"
                                    class="btn-coffee btn-block mt-3">

                                    <i class="fa fa-shopping-cart mr-2"></i>

                                    Tambah ke Keranjang

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- TOMBOL LIHAT KERANJANG -->
        <div class="text-center mt-4 mb-5">

            <a href="checkout.php" class="btn-coffee">

                <i class="fa fa-shopping-cart mr-2"></i>

                Lihat Keranjang (<?php echo $total_item; ?>)

            </a>

        </div>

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
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

</body>
</html>
