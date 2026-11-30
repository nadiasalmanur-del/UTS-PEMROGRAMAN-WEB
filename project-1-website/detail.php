```php
<?php
$services = [
    [
        "name" => "Sea & Air Transportation",
        "description" => "Layanan transportasi pengiriman barang melalui jalur laut dan udara untuk kebutuhan domestik maupun internasional.",
        "icon" => "🚢",
        "features" => [
            "Pengiriman melalui jalur laut",
            "Pengiriman melalui jalur udara",
            "Jangkauan domestik dan internasional"
        ]
    ],
    [
        "name" => "Land Transportation",
        "description" => "Layanan pengiriman darat untuk mendukung kebutuhan distribusi barang secara aman dan efisien.",
        "icon" => "🚛",
        "features" => [
            "Distribusi barang melalui jalur darat",
            "Pengiriman antarkota",
            "Dukungan kebutuhan logistik"
        ]
    ],
    [
        "name" => "Heavy Haulage",
        "description" => "Layanan pengangkutan alat berat dan barang berukuran besar yang membutuhkan penanganan khusus.",
        "icon" => "🏗️",
        "features" => [
            "Transportasi alat berat",
            "Penanganan kargo berukuran besar",
            "Perencanaan transportasi khusus"
        ]
    ],
    [
        "name" => "Project Cargo",
        "description" => "Layanan pengiriman kargo untuk kebutuhan proyek industri, konstruksi, dan pengiriman peralatan khusus.",
        "icon" => "⚓",
        "features" => [
            "Pengiriman peralatan proyek",
            "Penanganan kargo khusus",
            "Dukungan kebutuhan logistik proyek"
        ]
    ],
    [
        "name" => "Freight Forwarding",
        "description" => "Layanan pengurusan dan koordinasi pengiriman barang dari lokasi asal hingga tujuan.",
        "icon" => "📦",
        "features" => [
            "Pengurusan proses pengiriman",
            "Koordinasi transportasi",
            "Dukungan pengiriman domestik dan internasional"
        ]
    ],
    [
        "name" => "Warehouse & Distribution",
        "description" => "Layanan penyimpanan dan distribusi barang untuk membantu pengelolaan rantai pasok.",
        "icon" => "🏢",
        "features" => [
            "Penyimpanan barang",
            "Pengelolaan distribusi",
            "Dukungan operasional rantai pasok"
        ]
    ]
];

$about = [
    "name" => "About Four Time Logistik",
    "description" => "PT. Four Time Logistik merupakan perusahaan yang bergerak di bidang jasa logistik, transportasi, dan freight forwarding. Kami menyediakan solusi pengiriman melalui jalur darat, laut, dan udara untuk mendukung kebutuhan distribusi serta berbagai proyek industri.",
    "icon" => "⚓",
    "features" => [
        "Integrated Logistics Solutions",
        "Land, Sea & Air Transportation",
        "Freight Forwarding Services",
        "Warehouse & Distribution"
    ]
];

$id = $_GET['id'] ?? '';

if ($id === 'about') {
    $detail = $about;
} elseif (ctype_digit((string)$id) && isset($services[(int)$id])) {
    $detail = $services[(int)$id];
} else {
    $detail = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail | Four Time Logistik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #172b43;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: #0b1e35;
            padding: 17px 0;
        }

        .navbar-brand {
            color: white;
            font-weight: 800;
        }

        .navbar-brand span {
            color: #42b4e8;
        }

        .detail-wrapper {
            flex: 1;
            padding: 70px 15px;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 12px 35px rgba(15,42,68,.06);
        }

        .detail-icon {
            font-size: 70px;
        }

        .detail-title {
            color: #10253d;
            font-weight: 800;
        }

        .feature-item {
            background: #f0f6fa;
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .btn-main {
            background: #239dd5;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-main:hover {
            background: #1685b9;
            color: white;
        }

        footer {
            background: #091a2d;
            color: #bdcad7;
            padding: 25px 10px;
            font-size: 12px;
        }

        @media(max-width:576px) {
            .detail-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            FOUR TIME <span>LOGISTIK.</span>
        </a>

        <a href="index.php" class="btn btn-outline-light btn-sm">
            ← Beranda
        </a>
    </div>
</nav>

<div class="detail-wrapper">
    <div class="container">

        <?php if ($detail !== null): ?>

            <div class="detail-card">

                <div class="text-center mb-4">
                    <div class="detail-icon">
                        <?= $detail['icon'] ?>
                    </div>

                    <h1 class="detail-title mt-3">
                        <?= htmlspecialchars($detail['name']) ?>
                    </h1>
                </div>

                <p class="text-secondary text-center mb-4" style="line-height:2">
                    <?= htmlspecialchars($detail['description']) ?>
                </p>

                <h5 class="fw-bold mb-3">Informasi Layanan</h5>

                <?php foreach ($detail['features'] as $feature): ?>
                    <div class="feature-item">
                        <span class="text-primary fw-bold me-2">✓</span>
                        <?= htmlspecialchars($feature) ?>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-4">
                    <a href="index.php#services" class="btn btn-main">
                        ← Kembali ke Layanan
                    </a>
                </div>

            </div>

        <?php else: ?>

            <div class="detail-card text-center">
                <h1 class="fw-bold text-danger">404</h1>
                <h4>Detail tidak ditemukan</h4>
                <p class="text-secondary">
                    Halaman yang kamu cari tidak tersedia.
                </p>
                <a href="index.php" class="btn btn-main">
                    Kembali ke Beranda
                </a>
            </div>

        <?php endif; ?>

    </div>
</div>

<footer class="text-center">
    <div class="container">
        @Copyright by 24552011044_NADIA SALMA NURHIDAYAH, TIF RP24E CNS
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```