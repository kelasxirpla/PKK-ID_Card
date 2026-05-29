<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <title>Dashboard | ID Generator Premium</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #3b82f6;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body { 
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            position: relative;
            color: #1e293b;
        }

        /* Elemen Dekorasi Latar Belakang (Sama dengan tambah.php) */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: -1;
            animation: float 10s infinite alternate ease-in-out;
        }
        body::before { top: -100px; left: -100px; }
        body::after { bottom: -100px; right: -100px; animation-delay: -5s; }

        @keyframes float {
            from { transform: translateY(0) scale(1); }
            to { transform: translateY(50px) scale(1.1); }
        }

        .navbar {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: #fff;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .menu-card { 
            border-radius: 32px; 
            border: 1px solid rgba(255, 255, 255, 0.3); 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            color: inherit;
            overflow: hidden;
        }

        .menu-card:hover { 
            transform: translateY(-15px); 
            background: #ffffff;
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.3);
            color: inherit;
        }

        .icon-box { 
            font-size: 3.5rem; 
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .menu-card:hover .icon-box {
            transform: scale(1.2) rotate(5deg);
        }

        .header-title {
            font-weight: 800;
            color: white;
            text-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-logout {
            border-radius: 12px;
            font-weight: 700;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .welcome-badge {
            display: inline-block;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            color: white;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-5 shadow-sm py-3">
    <div class="container">
        <span class="navbar-brand h1 mb-0">ID GENERATOR PRO</span>
        <a href="logout.php" class="btn btn-logout">Keluar</a>
    </div>
</nav>

<div class="container">
    <div class="text-center mb-5">
        <div class="welcome-badge">Dashboard System</div>
        <h1 class="header-title mb-2">Halo, <strong><?php echo $_SESSION['user']; ?></strong>!</h1>
        <p class="text-white-50">Silakan pilih modul untuk mulai mengelola data siswa.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-10 col-md-5 col-lg-4">
            <a href="tambah.php" class="card h-100 text-center p-5 menu-card shadow-sm">
                <div class="icon-box">✨</div>
                <h4 class="fw-800 text-primary mb-2">Tambah Data</h4>
                <p class="text-muted small">Input biodata dan unggah foto profil siswa baru secara instan.</p>
            </a>
        </div>

        <div class="col-10 col-md-5 col-lg-4">
            <a href="lihat.php" class="card h-100 text-center p-5 menu-card shadow-sm">
                <div class="icon-box">📇</div>
                <h4 class="fw-800 text-primary mb-2">Manajemen ID</h4>
                <p class="text-muted small">Kelola, tinjau, dan cetak semua kartu pelajar dengan format siap pakai.</p>
            </a>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-white-50 small" style="letter-spacing: 1px;">&copy; 2026 ID CARD STUDENT DIGITAL- Premium ID System</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>