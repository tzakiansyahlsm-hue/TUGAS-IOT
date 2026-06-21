<?php
/** @var array[] $rows */
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Data - TirtaSense IoT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #ec407a, #d81b60); color: white; }
        .logo { font-size: 28px; font-weight: bold; }
        .sidebar .nav-link { color: rgba(255,255,255,.85); padding: 12px 15px; border-radius: 10px; margin-bottom: 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.2); color: white; }
        .menu-title { font-size: 12px; letter-spacing: 2px; margin-top: 30px; margin-bottom: 10px; opacity: .7; }
        .topbar { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin-bottom: 30px; }
        .table-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,.08); padding: 25px; }
        .badge-baik { background: #16a34a; color: white; }
        .badge-sedang { background: #f59e0b; color: white; }
        .badge-buruk { background: #dc2626; color: white; }
        .badge-status { padding: 8px 15px; border-radius: 20px; color: white; }
        .table th { color: #777; }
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
            <a href="/riwayat-data" class="nav-link active">📋 Riwayat Data</a>
            <a href="/statistik" class="nav-link">📈 Statistik</a>
            <a href="/laporan" class="nav-link">📄 Laporan</a>
            <a href="/pengaturan" class="nav-link">⚙️ Pengaturan</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">Riwayat Data</h3>
                    <div class="text-muted">Semua data monitoring kualitas air</div>
                </div>
                <a href="/dashboard" class="btn btn-outline-secondary">Beranda</a>
            </div>

            <div class="table-card">
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h4 class="fw-bold">Data TDS Lengkap</h4>
                        <div class="text-muted">Tampilkan semua data yang tersimpan</div>
                    </div>
                    <span class="badge bg-primary">Total <?= count($rows) ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nilai TDS</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($rows as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nilai_tds']) ?> ppm</td>
                                    <td>
                                        <span class="badge-status badge-<?= strtolower($row['status']) ?>">
                                            <?= esc($row['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d-m-Y H:i:s', strtotime($row['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
