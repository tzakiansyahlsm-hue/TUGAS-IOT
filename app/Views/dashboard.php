<?php
/** @var array|null $latest */
/** @var array[] $rows */

function statusBadgeClass(string $status): string
{
    $status = strtolower($status);

    if ($status === 'baik') {
        return 'badge-baik';
    }

    if ($status === 'sedang') {
        return 'badge-sedang';
    }

    return 'badge-buruk';
}

function statusLabel(string $status): string
{
    return match (strtolower($status)) {
        'baik' => 'Air Baik',
        'sedang' => 'Air Sedang',
        default => 'Air Buruk',
    };
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Kualitas Air</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            min-height:100vh;
            background:linear-gradient(180deg,#ec407a,#d81b60);
            color:white;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
        }

        .sidebar .nav-link{
            color:rgba(255,255,255,.85);
            padding:12px 15px;
            border-radius:10px;
            margin-bottom:8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active{
            background:rgba(255,255,255,.2);
            color:white;
        }

        .menu-title{
            font-size:12px;
            letter-spacing:2px;
            margin-top:30px;
            margin-bottom:10px;
            opacity:.7;
        }

        .topbar{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
            margin-bottom:30px;
        }

        .card-dashboard{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
            height:100%;
        }

        .card-dashboard h2{
            font-weight:bold;
        }

        .icon-box{
            width:60px;
            height:60px;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:28px;
        }

        .bg-yellow{
            background:#fff3cd;
        }

        .bg-green{
            background:#d1fae5;
        }

        .bg-pink{
            background:#fce7f3;
        }

        .table-card{
            background:white;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
            padding:25px;
        }

        .badge-baik{
            background:#16a34a;
        }

        .badge-sedang{
            background:#f59e0b;
        }

        .badge-buruk{
            background:#dc2626;
        }

        .badge-status{
            padding:8px 15px;
            border-radius:20px;
            color:white;
        }

        .table th{
            color:#777;
        }

        .mini-text{
            color:#999;
            font-size:13px;
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar p-4">

            <div class="logo mb-5">
                TirtaSense IoT
                <div style="font-size:13px;font-weight:400;">
                    Water Quality Monitoring
                </div>
            </div>

            <div class="menu-title">
                MENU
            </div>

            <a href="/dashboard" class="nav-link active">
                📊 Dashboard
            </a>

            <a href="/riwayat-data" class="nav-link">
                📋 Riwayat Data
            </a>

            <a href="/statistik" class="nav-link">
                📈 Statistik
            </a>

            <a href="/laporan" class="nav-link">
                📄 Laporan
            </a>

            <a href="/pengaturan" class="nav-link">
                ⚙️ Pengaturan
            </a>

        </div>

        <!-- CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">

            <!-- TOPBAR -->
            <div class="topbar d-flex justify-content-between align-items-center">

                <div>
                    <h3 class="fw-bold mb-0">
                        Analytics
                    </h3>

                    <div class="text-muted">
                        Dashboard Monitoring Kualitas Air
                    </div>
                </div>

                <a href="/dashboard" class="btn btn-outline-secondary">
                    Dashboard
                </a>

            </div>

            <!-- CARD -->
            <div class="row g-4 mb-4">

                <!-- NILAI TDS -->
                <div class="col-md-4">

                    <div class="card-dashboard">

                        <div class="d-flex justify-content-between">

                            <div>

                                <div class="mini-text">
                                    NILAI TDS
                                </div>

                                <h2>
                                    <?= esc($latest['nilai_tds'] ?? '-') ?>
                                </h2>

                                <div class="text-success">
                                    Realtime Sensor
                                </div>

                            </div>

                            <div class="icon-box bg-yellow">
                                💧
                            </div>

                        </div>

                    </div>

                </div>

                <!-- STATUS -->
                <div class="col-md-4">

                    <div class="card-dashboard">

                        <div class="d-flex justify-content-between">

                            <div>

                                <div class="mini-text">
                                    STATUS AIR
                                </div>

                                <h2>
                                    <?= esc($latest['status'] ?? '-') ?>
                                </h2>

                                <div class="text-primary">
                                    <?= statusLabel($latest['status'] ?? 'buruk') ?>
                                </div>

                            </div>

                            <div class="icon-box bg-pink">
                                📊
                            </div>

                        </div>

                    </div>

                </div>

                <!-- UPDATE -->
                <div class="col-md-4">

                    <div class="card-dashboard">

                        <div class="d-flex justify-content-between">

                            <div>

                                <div class="mini-text">
                                    UPDATE TERAKHIR
                                </div>

                                <h5 class="fw-bold">

                                    <?= isset($latest['created_at'])
                                        ? date('d-m-Y H:i:s', strtotime($latest['created_at']))
                                        : '-' ?>

                                </h5>

                                <div class="text-success">
                                    Latest Data
                                </div>

                            </div>

                            <div class="icon-box bg-green">
                                🕒
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- STATUS DAN JUMLAH DATA -->
            <div class="row g-4 mb-4">

                <div class="col-md-6">

                    <div class="card-dashboard">

                        <div class="mini-text">
                            KUALITAS AIR
                        </div>

                        <h3 class="fw-bold">

                            <?= statusLabel($latest['status'] ?? 'buruk') ?>

                        </h3>

                        <span class="badge-status <?= statusBadgeClass($latest['status'] ?? 'buruk') ?>">

                            <?= esc($latest['status'] ?? '-') ?>

                        </span>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card-dashboard">

                        <div class="mini-text">
                            JUMLAH DATA
                        </div>

                        <h3 class="fw-bold">

                            <?= count($rows) ?>

                        </h3>

                        <div class="text-primary">
                            Data Terakhir
                        </div>

                    </div>

                </div>

            </div>

            <!-- TABEL -->
            <div class="table-card">

                <div class="d-flex justify-content-between mb-4">

                    <div>

                        <h4 class="fw-bold">
                            Riwayat Data TDS
                        </h4>

                        <div class="text-muted">
                            10 data terakhir monitoring kualitas air
                        </div>

                    </div>

                    <span class="badge bg-primary">
                        Total <?= count($rows) ?>
                    </span>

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

                        <?php foreach ($rows as $i => $row): ?>

                            <tr>

                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= esc($row['nilai_tds']) ?> ppm
                                </td>

                                <td>

                                    <span class="badge-status <?= statusBadgeClass($row['status']) ?>">

                                        <?= esc($row['status']) ?>

                                    </span>

                                </td>

                                <td>

                                    <?= date('d-m-Y H:i:s', strtotime($row['created_at'])) ?>

                                </td>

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