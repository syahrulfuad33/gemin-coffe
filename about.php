
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>About Us - GEMIN COFFE</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Gemin Coffee, coffee shop, biji kopi pilihan" name="keywords">
    <meta content="Kenali cerita dan kualitas Gemin Coffee." name="description">

    <link href="img/favicon.ico" rel="icon">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <link href="css/style.min.css" rel="stylesheet">

    <style>
        .about-story {
            padding: 80px 0;
        }

        .about-image {
            position: relative;
            min-height: 480px;
        }

        .about-image img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border-radius: 8px;
        }

        .about-label {
            position: absolute;
            bottom: 25px;
            left: -20px;
            background: #da9f5b;
            color: white;
            padding: 22px 28px;
            border-radius: 5px;
            box-shadow: 0 8px 25px rgba(0,0,0,.2);
        }

        .about-label h2 {
            font-size: 38px;
            margin: 0;
            color: white;
        }

        .about-label p {
            margin: 0;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .story-content h2 {
            font-size: 38px;
            font-weight: 700;
            color: #33211d;
        }

        .story-content p {
            color: #666;
            line-height: 1.9;
        }

        .story-subtitle {
            color: #da9f5b;
            letter-spacing: 4px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .about-feature {
            background: #fffaf5;
            padding: 75px 0;
        }

        .feature-card {
            background: #fff;
            padding: 35px 25px;
            text-align: center;
            height: 100%;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,.12);
        }

        .feature-icon {
            width: 75px;
            height: 75px;
            line-height: 75px;
            margin: 0 auto 22px;
            background: #fff0df;
            color: #da9f5b;
            font-size: 30px;
            border-radius: 50%;
        }

        .feature-card h4 {
            color: #33211d;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #777;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .about-quote {
            padding: 90px 15px;
            text-align: center;
            background: linear-gradient(rgba(51,33,29,.88), rgba(51,33,29,.88)),
            url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1600') center/cover;
        }

        .about-quote h2 {
            color: #da9f5b;
            font-size: 18px;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .about-quote h3 {
            color: #fff;
            font-size: 35px;
            font-weight: 600;
            max-width: 750px;
            margin: 20px auto;
            line-height: 1.5;
        }

        .about-quote p {
            color: #ddd;
            letter-spacing: 2px;
        }

        .about-vision {
            padding: 80px 0;
        }

        .vision-image {
            height: 400px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .vision-list h5 {
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }

        .vision-list i {
            color: #da9f5b;
            margin-right: 12px;
        }

        @media (max-width: 767px) {
            .about-label {
                left: 10px;
                bottom: 10px;
            }

            .about-image {
                min-height: 350px;
            }

            .about-image img {
                height: 350px;
            }

            .story-content h2 {
                font-size: 30px;
            }

            .about-quote h3 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar Start -->
    <div class="container-fluid p-0 nav-bar">
        <nav class="navbar navbar-expand-lg bg-none navbar-dark py-3">
            <a href="index.php" class="navbar-brand px-lg-4 m-0">
                <h1 class="m-0 display-4 text-uppercase text-white">GEMIN COFFE</h1>
            </a>

            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto p-4">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link active">About</a>
                    <a href="service.php" class="nav-item nav-link">Service</a>
                     <a href="contact.php" class="nav-item nav-link">Contact</a>
                    <a href="menu.php" class="nav-item nav-link">Menu</a>
                      <a href="menu.php" class="nav-item nav-link">Reservation</a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 position-relative overlay-bottom">
        <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 400px">
            <h1 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase">Tentang Kami</h1>
            <div class="d-inline-flex mb-lg-5">
                <p class="m-0 text-white"><a class="text-white" href="index.php">Beranda</a></p>
                <p class="m-0 text-white px-2">/</p>
                <p class="m-0 text-white">Tentang Kami</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- About Story Start -->
    <section class="about-story">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=900"
                             alt="Suasana coffee shop Gemin Coffee">

                        <div class="about-label">
                            <h2>2026</h2>
                            <p>AWAL PERJALANAN KAMI</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 pl-lg-5 story-content">
                    <span class="story-subtitle">Our Story</span>
                    <h2 class="mt-3 mb-4">Lebih Dari Sekadar Secangkir Kopi</h2>

                    <p>
                        Gemin Coffee hadir dari kecintaan kami terhadap kopi dan keinginan
                        untuk memberikan pengalaman menikmati kopi yang berbeda.
                        Kami percaya bahwa secangkir kopi bukan hanya tentang rasa,
                        tetapi juga tentang cerita, suasana, dan momen yang tercipta di dalamnya.
                    </p>

                    <p>
                        Sejak berdiri pada tahun 2026, Gemin Coffee berkomitmen menghadirkan
                        biji kopi pilihan dengan kualitas terbaik. Kami memperhatikan setiap
                        proses, mulai dari pemilihan biji kopi hingga menghasilkan cita rasa
                        yang khas dan berkualitas.
                    </p>

                    <p>
                        Melalui Gemin Coffee, kami ingin menjadi tempat bagi setiap orang
                        untuk menikmati kopi, bersantai, bekerja, dan berbagi cerita.
                    </p>

                    <a href="menu.php" class="btn btn-primary font-weight-bold py-3 px-4 mt-3">
                        Jelajahi Menu Kami
                    </a>
                </div>

            </div>
        </div>
    </section>
    <!-- About Story End -->


    <!-- Quote Start -->
    <section class="about-quote">
        <h2>Gemin Coffee</h2>
        <h3>"Setiap Cangkir Memiliki Cerita, Setiap Tegukan Menghadirkan Makna."</h3>
        <p>GOOD COFFEE • GOOD MOOD • GOOD MOMENT</p>
    </section>
    <!-- Quote End -->


    <!-- Feature Start -->
    <section class="about-feature">
        <div class="container">

            <div class="section-title text-center">
                <h4 class="text-primary text-uppercase" style="letter-spacing: 5px;">Mengapa Gemin Coffee?</h4>
                <h1 class="display-4">Apa yang Membuat Kami Berbeda?</h1>
            </div>

            <div class="row mt-5">

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h4>Biji Kopi Pilihan</h4>
                        <p>
                            Kami menghadirkan berbagai pilihan biji kopi berkualitas
                            dengan karakter rasa yang unik dari berbagai daerah.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mug-hot"></i>
                        </div>
                        <h4>Kualitas Terbaik</h4>
                        <p>
                            Setiap produk dipilih dan dipersiapkan dengan perhatian
                            terhadap kualitas agar memberikan pengalaman terbaik.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Dibuat dengan Cinta</h4>
                        <p>
                            Kami ingin setiap pelanggan merasa nyaman dan menikmati
                            pengalaman istimewa dalam setiap kunjungan.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Feature End -->


    <!-- Vision Mission Start -->
    <section class="about-vision">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="story-subtitle">Our Vision & Mission</span>
                    <h2 class="mt-3 mb-4" style="font-weight:700; color:#33211d;">
                        Visi dan Misi Kami
                    </h2>

                    <p class="text-muted" style="line-height:1.9;">
                        Kami ingin menjadikan Gemin Coffee sebagai tempat menikmati
                        kopi yang mengutamakan kualitas, kenyamanan, dan kepuasan pelanggan.
                    </p>

                    <div class="vision-list mt-4">
                        <h5><i class="fas fa-check-circle"></i> Menyediakan biji kopi pilihan berkualitas.</h5>
                        <h5><i class="fas fa-check-circle"></i> Memberikan pelayanan yang ramah dan terbaik.</h5>
                        <h5><i class="fas fa-check-circle"></i> Menghadirkan suasana yang nyaman bagi pelanggan.</h5>
                        <h5><i class="fas fa-check-circle"></i> Mengembangkan kecintaan terhadap kopi lokal.</h5>
                    </div>

                    <a href="contact.php" class="btn btn-secondary font-weight-bold py-3 px-4 mt-3">
                        Hubungi Kami
                    </a>
                </div>

                <div class="col-lg-6">
                    <img class="vision-image"
                         src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=900"
                         alt="Kopi dan suasana Gemin Coffee">
                </div>

            </div>
        </div>
    </section>
    <!-- Vision Mission End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i class="fa fa-angle-double-up"></i>
    </a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="js/main.js"></script>

</body>
</html>
