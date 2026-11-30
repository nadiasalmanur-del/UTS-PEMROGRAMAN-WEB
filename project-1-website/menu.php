
<?php
$shipments = [
    [
        "id" => "FTL-001",
        "cargo" => "Excavator",
        "destination" => "Kalimantan",
        "transport" => "Sea Freight",
        "status" => "Dalam Pengiriman"
    ],
    [
        "id" => "FTL-002",
        "cargo" => "Bulldozer",
        "destination" => "Sulawesi",
        "transport" => "Heavy Haulage",
        "status" => "Diproses"
    ],
    [
        "id" => "FTL-003",
        "cargo" => "Mobile Crane",
        "destination" => "Sumatera",
        "transport" => "Project Cargo",
        "status" => "Selesai"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Four Time Logistik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f6fa;
            color: #182b42;
        }

        .sidebar {
            background: #0b1e35;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .brand {
            color: white;
            font-weight: 800;
            font-size: 19px;
            margin-bottom: 45px;
        }

        .brand span {
            color: #42b4e8;
        }

        .side-link {
            display: block;
            color: #bdcddd;
            padding: 13px;
            margin-bottom: 9px;
            border-radius: 8px;
            text-decoration: none;
        }

        .side-link:hover,
        .side-link.active {
            background: #1c4566;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 13px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            height: 100%;
            border: 1px solid #edf0f4;
        }

        .stat-icon {
            font-size: 30px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            color: #123c60;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-top: 28px;
        }

        .status {
            background: #e4f4ff;
            color: #1682b8;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status.done {
            background: #e1f6e9;
            color: #198754;
        }

        .status.process {
            background: #fff1d9;
            color: #a66a00;
        }

        .welcome {
            background: linear-gradient(120deg, #123653, #1c638b);
            color: white;
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 28px;
        }

        .welcome p {
            color: #d0e3f0;
        }

        .logout {
            color: #ffaaaa;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                FOUR TIME <span>LOGISTIK.</span>
            </div>

            <p class="text-white-50 small">MAIN MENU</p>

            <a href="menu.php" class="side-link active">
                🏠 Dashboard
            </a>

            <a href="index.php" class="side-link">
                🌐 Website
            </a>

            <a href="index.php#services" class="side-link">
                🚢 Layanan
            </a>

            <a href="detail.php?id=2" class="side-link">
                🏗️ Heavy Haulage
            </a>

            <a href="detail.php?id=3" class="side-link">
                ⚓ Project Cargo
            </a>

            <hr style="border-color:#52667a">

            <a href="login.php" class="side-link logout">
                ↪ Logout
            </a>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 main-content">

            <div class="topbar">

                <div>
                    <h5 class="fw-bold mb-1">Dashboard</h5>
                    <small class="text-secondary">
                        Four Time Logistik Management
                    </small>
                </div>

                <div class="fw-semibold">
                    👤 Nadia
                </div>

            </div>

            <!-- WELCOME -->
            <section class="welcome">

                <span class="badge bg-info text-dark mb-3">
                    LOGISTICS MANAGEMENT
                </span>

                <h2 class="fw-bold">
                    Welcome to Four Time Logistik!
                </h2>

                <p class="mb-0">
                    Kelola dan pantau informasi pengiriman
                    serta kebutuhan logistik melalui dashboard ini.
                </p>

            </section>

            <!-- STATISTICS -->
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <p class="text-secondary mt-3 mb-1">
                            Total Pengiriman
                        </p>
                        <div class="stat-number">3</div>
                        <small class="text-secondary">
                            Data pengiriman dummy
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">🚢</div>
                        <p class="text-secondary mt-3 mb-1">
                            Dalam Pengiriman
                        </p>
                        <div class="stat-number">1</div>
                        <small class="text-secondary">
                            Sedang dalam perjalanan
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <p class="text-secondary mt-3 mb-1">
                            Pengiriman Selesai
                        </p>
                        <div class="stat-number">1</div>
                        <small class="text-secondary">
                            Berhasil diselesaikan
                        </small>
                    </div>
                </div>

            </div>

            <!-- SHIPMENT TABLE -->
            <section class="table-card">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Data Pengiriman
                        </h5>

                        <small class="text-secondary">
                            Informasi pengiriman kargo perusahaan
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        Sample Data
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID Pengiriman</th>
                                <th>Nama Kargo</th>
                                <th>Tujuan</th>
                                <th>Transportasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($shipments as $shipment): ?>

                            <tr>
                                <td class="fw-bold">
                                    <?= htmlspecialchars($shipment["id"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($shipment["cargo"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($shipment["destination"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($shipment["transport"]) ?>
                                </td>

                                <td>
                                    <?php
                                    $class = "status";

                                    if ($shipment["status"] === "Selesai") {
                                        $class .= " done";
                                    } elseif ($shipment["status"] === "Diproses") {
                                        $class .= " process";
                                    }
                                    ?>

                                    <span class="<?= $class ?>">
                                        <?= htmlspecialchars($shipment["status"]) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <footer class="text-center text-secondary mt-4 small">
                © Copyright by 24552011044_NADIA_SALMA_NURHIDAYAH_TIF_RP_24E_CNS
                <br>
                PT. Four Time Logistik
            </footer>

        </main>

    </div>
</div>

</body>
</html>
