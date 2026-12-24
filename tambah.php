
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'koneksi.php';

$error = "";
$nama = "";
$harga = "";

// PROSES TAMBAH PRODUK
if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama'] ?? "");
    $harga = trim($_POST['harga'] ?? "");

    if ($nama === "" || $harga === "") {
        $error = "Nama dan harga produk wajib diisi.";

    } elseif (!is_numeric($harga) || (float)$harga <= 0) {
        $error = "Harga produk harus berupa angka lebih dari 0.";

    } elseif (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        $error = "Silakan pilih gambar produk terlebih dahulu.";

    } elseif ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
        $error = "Ukuran gambar maksimal 3 MB.";

    } else {

        // Validasi jenis gambar
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
        finfo_close($finfo);

        $formatGambar = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($formatGambar[$mime])) {
            $error = "Format gambar harus JPG, PNG, atau WEBP.";

        } else {

            // Membuat folder uploads jika belum tersedia
            $folderUpload = __DIR__ . '/uploads/';

            if (!is_dir($folderUpload)) {
                mkdir($folderUpload, 0755, true);
            }

            // Nama file gambar dibuat unik
            $namaFile = 'produk_' . uniqid() . '.' . $formatGambar[$mime];

            $tujuanUpload = $folderUpload . $namaFile;
            $lokasiGambar = 'uploads/' . $namaFile;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuanUpload)) {

                // Simpan produk ke database
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO produk (nama, harga, gambar) VALUES (?, ?, ?)"
                );

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sss",
                        $nama,
                        $harga,
                        $lokasiGambar
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);

                        header("Location: produk.php");
                        exit();

                    } else {
                        $error = "Gagal menyimpan produk: " . mysqli_error($conn);
                        mysqli_stmt_close($stmt);
                        unlink($tujuanUpload);
                    }

                } else {
                    $error = "Gagal menyiapkan penyimpanan produk.";
                    unlink($tujuanUpload);
                }

            } else {
                $error = "Gagal mengunggah gambar produk.";
            }
        }
    }
}

$namaAdmin = $_SESSION['admin_username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Gemin Coffee</title>

    <link rel="stylesheet" href="admin.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.04);
            max-width: 850px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            color: #3b241b;
            margin: 8px 0;
        }

        .form-heading p {
            color: #999;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #493126;
            margin-bottom: 9px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e4ded9;
            border-radius: 9px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: .2s;
            background: #fff;
        }

        .form-control:focus {
            border-color: #936444;
            box-shadow: 0 0 0 3px rgba(147,100,68,.10);
        }

        .upload-area {
            border: 2px dashed #d6c4b5;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            background: #fcfaf8;
            cursor: pointer;
            transition: .2s;
        }

        .upload-area:hover {
            border-color: #936444;
            background: #f8f1eb;
        }

        .upload-area i {
            font-size: 38px;
            color: #936444;
            margin-bottom: 12px;
        }

        .upload-area p {
            margin: 5px 0;
            color: #5b4638;
            font-weight: 600;
        }

        .upload-area small {
            color: #999;
        }

        .upload-area input {
            display: none;
        }

        .preview-container {
            margin-top: 18px;
            display: none;
        }

        .preview-container img {
            width: 180px;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .preview-container p {
            color: #777;
            font-size: 12px;
            margin-top: 8px;
        }

        .form-buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-submit,
        .btn-back {
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: inline-block;
        }

        .btn-submit {
            background: #805638;
            color: white;
        }

        .btn-submit:hover {
            background: #5c3927;
            color: white;
        }

        .btn-back {
            background: #eee9e5;
            color: #513b2d;
        }

        .btn-back:hover {
            background: #ddd2c9;
            color: #513b2d;
        }

        .error-message {
            padding: 13px 16px;
            background: #ffe8e8;
            color: #b52d2d;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .form-container {
                padding: 20px;
            }

            .form-buttons {
                flex-direction: column;
            }

            .form-buttons a,
            .form-buttons button {
                text-align: center;
                width: 100%;
            }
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

            <a href="produk.php" class="menu-link active">
                <i class="fas fa-box-open"></i> Produk
            </a>

            <a href="pesanan.php" class="menu-link">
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

        <div class="topbar">
            <div>
                <span class="topbar-subtitle">GEMIN COFFEE MANAGEMENT</span>
                <h1>Tambah Produk</h1>
                <p>Tambahkan produk kopi baru ke dalam katalog Gemin Coffee.</p>
            </div>
        </div>

        <section class="form-container">

            <div class="form-heading">
                <span class="section-subtitle">MANAJEMEN PRODUK</span>
                <h2><i class="fas fa-plus-circle"></i> Form Tambah Produk</h2>
                <p>Lengkapi informasi produk dan unggah gambar produk.</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="nama">Nama Produk</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        placeholder="Contoh: Arabica Gayo"
                        value="<?php echo htmlspecialchars($nama); ?>"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="harga">Harga Produk (Rp)</label>

                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        class="form-control"
                        placeholder="Contoh: 85000"
                        min="1"
                        step="0.01"
                        value="<?php echo htmlspecialchars($harga); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Gambar Produk</label>

                    <label for="gambar" class="upload-area">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik untuk memilih gambar produk</p>
                        <small>Format JPG, PNG, WEBP (Maksimal 3 MB)</small>
                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >
                    </label>

                    <div class="preview-container" id="previewContainer">
                        <img id="previewGambar" src="" alt="Preview gambar produk">
                        <p>Preview gambar produk</p>
                    </div>
                </div>

                <div class="form-buttons">

                    <button type="submit" name="tambah" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>

                    <a href="produk.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>

                </div>

            </form>

        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Gemin Coffee. All Rights Reserved.
        </footer>

    </main>

</div>

<script>
document.getElementById('gambar').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (file) {
        const preview = document.getElementById('previewGambar');
        const container = document.getElementById('previewContainer');

        preview.src = URL.createObjectURL(file);
        container.style.display = 'block';
    }

});
</script>

</body>
</html>
