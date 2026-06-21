<?php ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - TirtaSense IoT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #ec407a, #d81b60); color: white; }
        .logo { font-size: 28px; font-weight: bold; }
        .sidebar .nav-link { color: rgba(255,255,255,.85); padding: 12px 15px; border-radius: 10px; margin-bottom: 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.2); color: white; }
        .menu-title { font-size: 12px; letter-spacing: 2px; margin-top: 30px; margin-bottom: 10px; opacity: .7; }
        .topbar { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin-bottom: 30px; }
        .card-dashboard { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,.08); height: 100%; }
        .card-dashboard h2 { font-weight: bold; }
        .icon-box { width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 28px; }
        .bg-yellow { background: #fff3cd; }
        .bg-blue { background: #dbeafe; }
        .bg-purple { background: #f3e8ff; }
        .bg-red { background: #fee2e2; }
        .mini-text { color: #999; font-size: 13px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-4">
            <div class="logo mb-5">
                TirtaSense IoT
                <div style="font-size:13px;font-weight:400;">Water Quality Monitoring</div>
            </div>
            <div class="menu-title">MENU</div>
            <a href="/dashboard" class="nav-link">📊 Dashboard</a>
            <a href="/riwayat-data" class="nav-link">📋 Riwayat Data</a>
            <a href="/statistik" class="nav-link active">📈 Statistik</a>
            <a href="/laporan" class="nav-link">📄 Laporan</a>
            <a href="/pengaturan" class="nav-link">⚙️ Pengaturan</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">Statistik</h3>
                    <div class="text-muted">Ringkasan analisis data TDS</div>
                </div>
                <a href="/dashboard" class="btn btn-outline-secondary">Beranda</a>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card-dashboard">
                        <div class="mini-text">TOTAL DATA</div>
                        <h2><?= $total ?></h2>
                        <div class="text-primary">Jumlah pengukuran</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-dashboard">
                        <div class="mini-text">RATA-RATA TDS</div>
                        <h2><?= $average ?></h2>
                        <div class="text-success">ppm</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-dashboard">
                        <div class="mini-text">MIN / MAX</div>
                        <h2><?= $min ?> / <?= $max ?></h2>
                        <div class="text-warning">ppm</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-dashboard">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="mini-text">STATUS BAIK</div>
                                <h2><?= $baik_count ?></h2>
                                <div style="color: #16a34a;">Air berkualitas baik</div>
                            </div>
                            <div class="icon-box bg-yellow">✓</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dashboard">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="mini-text">STATUS SEDANG</div>
                                <h2><?= $sedang_count ?></h2>
                                <div style="color: #f59e0b;">Air berkualitas sedang</div>
                            </div>
                            <div class="icon-box bg-blue">⚠</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dashboard">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="mini-text">STATUS BURUK</div>
                                <h2><?= $buruk_count ?></h2>
                                <div style="color: #dc2626;">Air berkualitas buruk</div>
                            </div>
                            <div class="icon-box bg-red">✕</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
