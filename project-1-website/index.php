
<?php
$services = [
    [
        "icon" => "🚢",
        "name" => "Sea & Air Transportation",
        "description" => "Solusi pengiriman kargo melalui jalur laut dan udara untuk kebutuhan domestik maupun internasional."
    ],
    [
        "icon" => "🚛",
        "name" => "Land Transportation",
        "description" => "Layanan transportasi darat untuk mendukung distribusi dan pengiriman berbagai jenis barang."
    ],
    [
        "icon" => "🏗️",
        "name" => "Heavy Haulage",
        "description" => "Penanganan pengangkutan alat berat dan kargo berukuran besar dengan perencanaan khusus."
    ],
    [
        "icon" => "⚓",
        "name" => "Project Cargo",
        "description" => "Solusi logistik untuk pengiriman peralatan besar dan kebutuhan proyek industri."
    ],
    [
        "icon" => "📦",
        "name" => "Freight Forwarding",
        "description" => "Pengelolaan proses pengiriman barang domestik maupun internasional."
    ],
    [
        "icon" => "🏢",
        "name" => "Warehouse & Distribution",
        "description" => "Layanan penyimpanan dan distribusi barang untuk mendukung rantai pasok."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PT. Four Time Logistik | Integrated Logistics</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            color: #18283e;
            background: #ffffff;
        }

        .navbar {
            background: #0b1e35;
            padding: 18px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .navbar-brand span {
            color: #42b4e8;
        }

        .nav-link {
            color: #dce7f2 !important;
            font-size: 14px;
            margin: 0 8px;
        }

        .hero {
            background:
                radial-gradient(ellipse at 85% 35%, #225b7e 0%, transparent 40%),
                linear-gradient(115deg, #0b1e35, #102e4a);
            color: white;
            padding: 105px 0;
            overflow: hidden;
        }

        .hero-tag {
            display: inline-block;
            color: #77d2ff;
            background: rgba(66,180,232,.13);
            border: 1px solid rgba(119,210,255,.35);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 60px);
            font-weight: 800;
            line-height: 1.15;
            margin-top: 25px;
        }

        .hero h1 span {
            color: #55c4f3;
        }

        .hero p {
            color: #c1d1e0;
            line-height: 1.9;
            max-width: 590px;
            margin-top: 22px;
        }

        .btn-main {
            background: #239dd5;
            color: white;
            padding: 13px 25px;
            border-radius: 7px;
            font-weight: 700;
            border: none;
        }

        .btn-main:hover {
            background: #1685b9;
            color: white;
        }

        .hero-visual {
            background: linear-gradient(145deg, #1a4665, #102b47);
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 25px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0,0,0,.2);
        }

        .hero-visual .ship {
            font-size: 100px;
            padding: 30px 0;
        }

        .visual-caption {
            color: #a9cce3;
            font-size: 13px;
        }

        .section-label {
            color: #168dc5;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: 34px;
            font-weight: 800;
            color: #10253d;
        }

        .about-section {
            padding: 90px 0;
        }

        .about-box {
            background: #f0f6fa;
            border-radius: 18px;
            padding: 40px;
        }

        .service-section {
            background: #f5f8fb;
            padding: 85px 0;
        }

        .service-card {
            background: white;
            border: 1px solid #e8eef3;
            padding: 28px;
            border-radius: 14px;
            height: 100%;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(15,42,68,.09);
        }

        .service-icon {
            font-size: 36px;
            margin-bottom: 18px;
        }

        .service-card h5 {
            font-size: 17px;
            font-weight: 800;
        }

        .service-card p {
            font-size: 13px;
            color: #718096;
            line-height: 1.8;
        }

        .cta-section {
            background: #123652;
            padding: 65px 0;
            color: white;
        }

        footer {
            background: #091a2d;
            color: #bdcad7;
            padding: 35px 0;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 70px 0;
            }

            .hero-visual {
                margin-top: 40px;
            }

            .section-title {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            FOUR TIME <span>LOGISTIK.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link" href="index.php">Beranda</a>
                <a class="nav-link" href="detail.php?id=about">Tentang Kami</a>
                <a class="nav-link" href="#services">Layanan</a>
                <a class="nav-link" href="login.php">Login</a>

                <a class="btn btn-main ms-lg-3 mt-2 mt-lg-0"
                   href="register.php">
                    Daftar Sekarang
                </a>

            </div>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <span class="hero-tag">
                    INTEGRATED LOGISTICS SOLUTIONS
                </span>

                <h1>
                    Connecting Business
                    Through <span>Smart Logistics.</span>
                </h1>

                <p>
                    PT. Four Time Logistik menghadirkan solusi
                    transportasi dan pengiriman barang melalui
                    jalur darat, laut, dan udara untuk mendukung
                    kebutuhan logistik dan proyek industri.
                </p>

                <a href="#services" class="btn btn-main mt-3">
                    Jelajahi Layanan →
                </a>

            </div>

            <div class="col-lg-5">

                <div class="hero-visual">

                    <div class="ship">🚢</div>

                    <h4 class="fw-bold">Logistics Beyond Limits</h4>

                    <p class="visual-caption">
                        Land • Sea • Air Transportation
                    </p>

                    <hr style="border-color:#66849c">

                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="fw-bold">LAND</h5>
                            <small class="visual-caption">Transportation</small>
                        </div>

                        <div class="col-6">
                            <h5 class="fw-bold">SEA</h5>
                            <small class="visual-caption">Freight</small>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section" id="about">
    <div class="container">

        <div class="row align-items-center g-4">

            <div class="col-lg-6">

                <span class="section-label">ABOUT OUR COMPANY</span>

                <h2 class="section-title mt-3">
                    Your Trusted Logistics Partner
                </h2>

                <p class="text-secondary mt-3" style="line-height:2">
                    PT. Four Time Logistik merupakan perusahaan
                    yang bergerak dalam bidang jasa pengurusan
                    transportasi dan freight forwarding.

                    Dengan layanan logistik terpadu, perusahaan
                    mendukung kebutuhan pengiriman barang melalui
                    jalur darat, laut, dan udara.
                </p>

                <a href="detail.php?id=about"
                   class="btn btn-main mt-2">
                    Pelajari Lebih Lanjut →
                </a>

            </div>

            <div class="col-lg-6">

                <div class="about-box text-center">

                    <div style="font-size:85px">⚓</div>

                    <h4 class="fw-bold mt-3">
                        Integrated Logistics
                    </h4>

                    <p class="text-secondary mb-0">
                        Transportation and Freight Forwarding Solutions
                    </p>

                </div>

            </div>

        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<section class="service-section" id="services">
    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">OUR SERVICES</span>

            <h2 class="section-title mt-3">
                Our Logistics Solutions
            </h2>

            <p class="text-secondary">
                Berbagai layanan untuk mendukung kebutuhan
                pengiriman dan transportasi Anda.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach ($services as $index => $service): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="service-card">

                        <div class="service-icon">
                            <?= $service["icon"] ?>
                        </div>

                        <h5>
                            <?= htmlspecialchars($service["name"]) ?>
                        </h5>

                        <p class="mt-3">
                            <?= htmlspecialchars($service["description"]) ?>
                        </p>

                        <a href="detail.php?id=<?= $index ?>"
                           class="text-primary text-decoration-none fw-bold small">
                            View Details →
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section text-center">
    <div class="container">

        <h2 class="fw-bold">
            Need Reliable Logistics Solutions?
        </h2>

        <p class="mt-3" style="color:#c2d4e2">
            Temukan solusi transportasi dan pengiriman
            yang sesuai dengan kebutuhan Anda.
        </p>

        <a href="register.php" class="btn btn-main mt-3">
            Get Started →
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">

        <h5 class="text-white fw-bold">
            PT. FOUR TIME LOGISTIK
        </h5>

        <p>
            Integrated Logistics & Transportation Solutions
        </p>

        <hr style="border-color:#53677b">

        <p class="mb-1">
            @Copyright by 24552011044_NADIA SALMA NURHIDAYAH, TIF RP24E CNS
        </p>

        <p class="mb-0">
            All Rights Reserved.
        </p>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
