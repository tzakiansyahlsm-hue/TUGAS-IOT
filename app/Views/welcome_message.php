<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - TirtaSense IoT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8bbd0 0%, #f06292 45%, #d81b60 100%);
            color: #1e1e1e;
        }
        .page-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 30px;
        }
        .page-card {
            width: 100%;
            max-width: 1180px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 28px;
            box-shadow: 0 30px 90px rgba(0,0,0,0.18);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 0;
        }
        .hero-left {
            padding: 60px 70px;
        }
        .brand-label {
            display: inline-block;
            color: #d81b60;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            font-size: .75rem;
            margin-bottom: 24px;
        }
        .hero-left h1 {
            margin: 0 0 24px;
            font-size: 3.2rem;
            line-height: 1.05;
            letter-spacing: -.04em;
        }
        .hero-left p {
            margin: 0 0 32px;
            color: #5f5f5f;
            font-size: 1rem;
            line-height: 1.85;
        }
        .btn-start {
            padding: 14px 34px;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 600;
        }
        .hero-left .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 40px;
        }
        .feature-box {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 24px 45px rgba(0,0,0,0.06);
        }
        .feature-box h4 {
            margin: 0 0 10px;
            font-size: 1rem;
            font-weight: 700;
        }
        .feature-box p {
            margin: 0;
            color: #6b7280;
            font-size: .95rem;
            line-height: 1.6;
        }
        .hero-right {
            background: linear-gradient(180deg, rgba(236,64,122,.98), rgba(216,27,96,.98));
            color: white;
            padding: 60px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .hero-right h2 {
            margin: 0 0 18px;
            font-size: 2.1rem;
        }
        .hero-right p {
            margin: 0 0 32px;
            font-size: 1rem;
            line-height: 1.8;
            opacity: .92;
        }
        .hero-right .highlight-card {
            background: rgba(255,255,255,.14);
            border-radius: 22px;
            padding: 24px;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.18);
        }
        .hero-right .highlight-card h3 {
            margin: 0 0 10px;
            font-size: 1.15rem;
        }
        .hero-right .highlight-card p {
            margin: 0;
            color: #f8f9fb;
            opacity: .9;
            line-height: 1.7;
        }
        @media(max-width: 992px) {
            .page-card {
                grid-template-columns: 1fr;
            }
            .hero-left {
                padding: 40px 30px 30px;
            }
            .hero-right {
                padding: 40px 30px;
            }
        }
        @media(max-width: 640px) {
            .hero-left h1 {
                font-size: 2.4rem;
            }
            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="page-card">
        <div class="hero-left">
            <span class="brand-label">TirtaSense IoT</span>
            <h1>Mulai Pantau Kualitas Air dengan Dashboard Pintar</h1>
            <p>Landing page awal ini dibuat untuk menampilkan aplikasi monitoring air yang modern dan konsisten. Tekan Mulai untuk membuka dashboard utama dan melihat data TDS secara real-time.</p>
            <a href="/dashboard" class="btn btn-lg btn-primary btn-start">Mulai</a>
            <div class="feature-grid">
                <div class="feature-box">
                    <h4>Riwayat Data</h4>
                    <p>Akses semua pengukuran TDS dalam tampilan tabel yang bersih.</p>
                </div>
                <div class="feature-box">
                    <h4>Statistik</h4>
                    <p>Ringkas jumlah kondisi air baik, sedang, dan buruk dalam satu halaman.</p>
                </div>
                <div class="feature-box">
                    <h4>Laporan</h4>
                    <p>Cetak laporan monitoring kualitas air untuk dokumentasi dan evaluasi.</p>
                </div>
                <div class="feature-box">
                    <h4>Pengaturan</h4>
                    <p>Kelola konfigurasi aplikasi dan parameter sensor dengan mudah.</p>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div>
                <h2>Desain Modern untuk Aplikasi Monitoring Air</h2>
            </div>
            <div class="highlight-card">
                <h3>Fitur Utama</h3>
                <p>Dashboard, riwayat data, statistik, laporan, dan pengaturan dirancang agar semua halaman tampil seragam dan mudah digunakan.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
