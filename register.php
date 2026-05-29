<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password diacak biar aman

    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi Berhasil!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun | ID Card System Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #3b82f6;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body { 
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* Elemen Dekorasi Latar Belakang (Identik dengan Login & Dashboard) */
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

        .register-card { 
            width: 100%; 
            max-width: 420px; 
            border-radius: 32px; 
            border: 1px solid rgba(255, 255, 255, 0.3); 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 20px;
        }

        .register-head { 
            text-align: center; 
            margin-bottom: 30px;
        }

        .register-head h3 {
            font-weight: 800;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .form-label-custom {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
            margin-bottom: 8px;
            font-weight: 700;
            display: block;
        }

        .form-control {
            border-radius: 16px;
            padding: 14px 18px;
            border: 2px solid transparent;
            background-color: rgba(241, 245, 249, 0.8);
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 5px rgba(59, 130, 246, 0.1);
            background-color: #fff;
            outline: none;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); 
            border: none; 
            border-radius: 16px;
            font-weight: 700; 
            padding: 16px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
            transition: all 0.3s ease;
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(30, 58, 138, 0.5);
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
        }

        .login-link {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .login-link:hover {
            color: var(--secondary);
        }

        .badge-premium {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(30, 58, 138, 0.1);
            border-radius: 50px;
            color: var(--primary);
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center px-3">
    <div class="card register-card mx-auto">
        <div class="card-body p-4">
            <div class="register-head">
                <div class="badge-premium">New Account</div>
                <h3>Buat Akun</h3>
                <p class="text-muted small">Daftar untuk akses sistem ID Card</p>
            </div>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label-custom">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Pilih username baru" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary w-100 btn-register shadow-sm">Daftar Sekarang</button>
                
                <div class="text-center mt-4">
                    <p class="small text-muted mb-0">Sudah memiliki akun? 
                        <a href="index.php" class="login-link">Login di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 