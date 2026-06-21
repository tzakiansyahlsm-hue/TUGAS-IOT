<?php ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - TirtaSense IoT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #ec407a, #d81b60); color: white; }
        .logo { font-size: 28px; font-weight: bold; }
        .sidebar .nav-link { color: rgba(255,255,255,.85); padding: 12px 15px; border-radius: 10px; margin-bottom: 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.2); color: white; }
        .menu-title { font-size: 12px; letter-spacing: 2px; margin-top: 30px; margin-bottom: 10px; opacity: .7; }
        .topbar { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin-bottom: 30px; }
        .card-setting { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,.08); margin-bottom: 20px; }
        .setting-group { border-bottom: 1px solid #eee; padding: 20px 0; }
        .setting-group:last-child { border-bottom: none; }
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
            <a href="/statistik" class="nav-link">📈 Statistik</a>
            <a href="/laporan" class="nav-link">📄 Laporan</a>
            <a href="/pengaturan" class="nav-link active">⚙️ Pengaturan</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">Pengaturan</h3>
                    <div class="text-muted">Konfigurasi sistem TirtaSense IoT</div>
                </div>
                <a href="/dashboard" class="btn btn-outline-secondary">Beranda</a>
            </div>

            <div class="card-setting">
                <h4 class="fw-bold mb-4">Informasi Sistem</h4>
                
                <div class="setting-group">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 fw-semibold">Nama Aplikasi</p>
                            <p class="text-muted mb-0">TirtaSense IoT</p>
                        </div>
                    </div>
                </div>

                <div class="setting-group">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 fw-semibold">Versi</p>
                            <p class="text-muted mb-0">1.0.0</p>
                        </div>
                    </div>
                </div>

                <div class="setting-group">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 fw-semibold">Database</p>
                            <p class="text-muted mb-0">db_iot_air</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-setting">
                <h4 class="fw-bold mb-4">Kalibrasi Sensor</h4>
                
                <div class="setting-group">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Nilai Minimum TDS</label>
                            <input type="number" class="form-control" value="0" placeholder="0">
                            <small class="text-muted">Nilai TDS minimal yang diukur sensor</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nilai Maksimum TDS</label>
                            <input type="number" class="form-control" value="2000" placeholder="2000">
                            <small class="text-muted">Nilai TDS maksimal yang diukur sensor</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-setting">
                <h4 class="fw-bold mb-4">Klasifikasi Status Air</h4>
                
                <div class="setting-group">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-2 fw-semibold">Status: Baik</p>
                            <p class="text-muted mb-0">TDS ≤ 300 ppm</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2 fw-semibold">Status: Sedang</p>
                            <p class="text-muted mb-0">TDS 301-600 ppm</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2 fw-semibold">Status: Buruk</p>
                            <p class="text-muted mb-0">TDS > 600 ppm</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-setting">
                <h4 class="fw-bold mb-4">API Endpoint</h4>
                
                <div class="setting-group">
                    <p class="mb-1 fw-semibold">POST API TDS</p>
                    <code class="text-danger">POST /api/tds</code>
                    <p class="text-muted mt-2 mb-0">Kirim data TDS dari ESP32 ke endpoint ini</p>
                </div>
            </div>

            <button class="btn btn-primary">💾 Simpan Pengaturan</button>
            <button class="btn btn-outline-secondary">↺ Reset</button>
        </div>
    </div>
</div>
</body>
</html>
