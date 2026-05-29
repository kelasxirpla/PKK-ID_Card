<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <title>Pratinjau ID Card | Premium System</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #3b82f6;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Base Styling - Disamakan dengan Index */
        body { 
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Elemen Dekorasi Latar Belakang (Senada dengan Index & Tambah) */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: -1;
            animation: float 10s infinite alternate ease-in-out;
        }
        body::before { top: -50px; left: -50px; }
        body::after { bottom: -50px; right: -50px; animation-delay: -5s; }

        @keyframes float {
            from { transform: translateY(0) scale(1); }
            to { transform: translateY(50px) scale(1.1); }
        }

        /* Navbar Style */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px 0;
        }

        /* Desain ID Card Premium */
        .id-card {
            width: 340px;
            min-height: 520px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding-bottom: 40px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: inline-block;
            margin: 15px;
            vertical-align: top;
            transition: all 0.4s ease;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .id-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }

        .btn-delete-card {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(220, 53, 69, 0.8);
            color: white;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            z-index: 10;
            transition: 0.3s;
            border: 2px solid white;
        }
        .btn-delete-card:hover { background: #dc3545; transform: scale(1.2); color: white; }

        .card-header-top {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important;
            color: white !important;
            padding: 25px 10px;
            border-bottom: 5px solid #fbbf24;
        }

        .card-header-top h5 { margin: 0; font-size: 1.1rem; font-weight: 800; letter-spacing: 1.5px; }

        .foto-siswa {
            width: 135px;
            height: 170px;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border-radius: 15px;
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .info-section {
            padding: 15px 25px;
            background: transparent;
            text-align: left;
        }

        .info-label { color: #64748b; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; }
        .info-value { color: #1e293b; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; word-wrap: break-word; }
        .mb-custom { margin-bottom: 8px; border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 4px; }

        .card-footer-tag { 
            position: absolute; 
            bottom: 12px; 
            width: 100%; 
            font-size: 0.7rem; 
            color: #1e3a8a; 
            font-weight: 800;
            letter-spacing: 1px;
        }

        .row-horizontal {
            display: flex !important;
            flex-wrap: nowrap !important; 
            overflow-x: auto;
            padding: 20px;
            scrollbar-width: thin;
        }

        /* LOGIKA CETAK BERSIH */
        @media print {
            .no-print, .btn-delete-card, script { display: none !important; }
            body { background: white !important; padding: 0 !important; margin: 0 !important; }
            body::before, body::after { display: none; }
            .row-horizontal { display: block !important; overflow: visible !important; padding: 0 !important; }
            .id-card { 
                box-shadow: none !important; 
                border: 1px solid #eee !important; 
                margin: 10px; 
                float: left;
                background: white !important;
                page-break-inside: avoid; 
            }
            .card-header-top { background: #1e3a8a !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="p-0">

<div class="navbar-custom no-print mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center px-4">
        <h4 class="fw-800 text-white m-0">Pratinjau ID Card</h4>
        <div>
            <a href="index.php" class="btn btn-sm btn-light fw-bold me-2 rounded-pill px-3">Menu Utama</a>
            <button onclick="window.print()" class="btn btn-sm btn-primary fw-bold rounded-pill px-3 shadow">Cetak Sekarang</button>
        </div>
    </div>
</div>
    
<div class="container-fluid">
    <div class="row-horizontal">
        <?php
        $data = mysqli_query($conn, "SELECT * FROM siswa");
        while($d = mysqli_fetch_array($data)){
        ?>
        <div class="col-auto">
            <div class="id-card">
                <a href="hapus.php?id=<?= $d['id']; ?>" class="btn-delete-card no-print" onclick="return confirm('Hapus ID Card ini?')">×</a>
                
                <div class="card-header-top">
                    <h5 class="fw-bold">KARTU PELAJAR</h5>
                </div>

                <img src="img/<?= $d['foto']; ?>" class="foto-siswa" onerror="this.src='https://via.placeholder.com/130x165?text=Foto'">
                
                <div class="info-section">
                    <div class="row mb-custom">
                        <div class="col-4 info-label">Nama</div>
                        <div class="col-8 info-value">: <?= $d['nama_lengkap']; ?></div>
                    </div>
                    <div class="row mb-custom">
                        <div class="col-4 info-label">NISN</div>
                        <div class="col-8 info-value">: <?= $d['nisn']; ?></div>
                    </div>
                    <div class="row mb-custom">
                        <div class="col-4 info-label">Sekolah</div>
                        <div class="col-8 info-value">: <?= $d['sekolah']; ?></div>
                    </div>
                    <div class="row mb-custom">
                        <div class="col-4 info-label">Agama</div>
                        <div class="col-8 info-value">: <?= $d['agama']; ?></div>
                    </div>
                    <div class="row">
                        <div class="col-4 info-label">Alamat</div>
                        <div class="col-8 info-value">: <?= $d['alamat']; ?></div>
                    </div>
                </div>

                <div class="card-footer-tag text-center">ID CARD STUDENT</div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>