<?php
session_start();

// Cek apakah file koneksi ada, jika tidak ada tampilkan pesan yang rapi
if (!file_exists('koneksi.php')) {
    die("<div style='color:red; padding:20px; text-align:center; font-family:sans-serif;'>
            <b>Error:</b> File 'koneksi.php' tidak ditemukan di folder ini!<br>
            Silahkan buat file tersebut agar aplikasi bisa berjalan.
         </div>");
}

include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password (pastikan saat register pakai password_hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user'] = $username;
            header("Location: index.php");
            exit;
        }
    }
    // Jika salah atau gagal
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | ID Card System Premium</title>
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

        /* Elemen Dekorasi Latar Belakang (Identik dengan Index & Tambah) */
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

        .card-login { 
            width: 100%; 
            max-width: 400px; 
            border-radius: 32px; 
            border: 1px solid rgba(255, 255, 255, 0.3); 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 10px;
        }

        .login-head { 
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; 
            padding: 35px 25px; 
            border-radius: 24px; 
            text-align: center; 
            box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
        }

        .login-head h4 {
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .login-head small {
            font-weight: 600;
            opacity: 0.9;
            letter-spacing: 0.5px;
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

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); 
            border: none; 
            border-radius: 16px;
            font-weight: 700; 
            padding: 16px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(30, 58, 138, 0.5);
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        }

        .alert-danger {
            border-radius: 12px;
            border: none;
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .register-link {
            color: var(--primary);
            font-weight: 700;
            transition: 0.3s;
        }

        .register-link:hover {
            color: var(--secondary);
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center px-3">
    <div class="card-login">
        <div class="login-head mb-4">
            <h4>ID CARD SYSTEM</h4>
            <small>Silahkan Login Terlebih Dahulu</small>
        </div>
        <div class="card-body p-3 p-md-4">
            
            <?php if(isset($error)) : ?>
                <div class="alert alert-danger text-center py-3 mb-4">
                    ⚠️ Username atau Password salah!
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-4">
                    <label class="form-label-custom">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">MASUK KE SISTEM</button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Belum memiliki akses? 
                    <a href="register.php" class="register-link text-decoration-none">Daftar Akun</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>