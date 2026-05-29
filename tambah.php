<?php include 'koneksi.php'; 
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $nisn = $_POST['nisn'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['sekolah'];
    
    // Proses Upload Foto Otomatis
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Pastikan folder "img" sudah kamu buat di folder proyekmu!
    move_uploaded_file($tmp, "img/".$foto);

    // Memasukkan data ke database
    $query = "INSERT INTO siswa VALUES('', '$nama', '$alamat', '$nisn', '$agama', '$sekolah', '$foto')";
    mysqli_query($conn, $query);
    
    header("Location: lihat.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <title>Premium Registration | ID System</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #3b82f6;
            --accent: #fbbf24;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body { 
            background: var(--bg-gradient);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow-x: hidden;
            position: relative;
        }

        /* Dekorasi Latar Belakang (Elemen Abstrak) */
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

        .card { 
            border-radius: 32px; 
            border: 1px solid rgba(255, 255, 255, 0.3); 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.3);
        }

        .header-title {
            font-weight: 800;
            background: linear-gradient(to right, #1e3a8a, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .form-label-custom {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
            margin-bottom: 6px;
            font-weight: 700;
            display: block;
        }

        .form-control, .form-select {
            border-radius: 16px;
            padding: 14px 18px;
            border: 2px solid transparent;
            background-color: rgba(241, 245, 249, 0.8);
            transition: all 0.3s ease;
            font-size: 0.9rem;
            color: #1e293b;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 5px rgba(59, 130, 246, 0.15);
            background-color: #fff;
            outline: none;
        }

        .btn-primary { 
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); 
            border: none; 
            border-radius: 16px;
            font-weight: 700; 
            padding: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
            transition: all 0.3s ease;
        }

        .btn-primary:hover { 
            background: linear-gradient(135deg, #3b82f6 0%, #1e3a8a 100%);
            transform: scale(1.02);
            box-shadow: 0 15px 25px -5px rgba(30, 58, 138, 0.5);
        }

        /* Custom File Input Wrapper */
        .file-upload-wrapper {
            position: relative;
        }

        input[type=file]::file-selector-button {
            border: none;
            background: #1e3a8a;
            padding: 8px 16px;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            margin-right: 15px;
            transition: 0.3s;
        }

        input[type=file]::file-selector-button:hover {
            background: #3b82f6;
        }

        .form-text {
            font-size: 0.75rem;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card mx-auto" style="max-width: 550px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-5">
                <div class="mb-2" style="display:inline-block; padding: 10px 20px; background: rgba(59, 130, 246, 0.1); border-radius: 50px;">
                    <span class="small fw-700 text-primary uppercase">Student Admission</span>
                </div>
                <h2 class="header-title mb-2">Registrasi Siswa</h2>
                <p class="text-muted small">Generate kartu identitas digital dengan satu klik.</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label-custom">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control shadow-sm" placeholder="Nama lengkap siswa" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label-custom">Alamat Domisili</label>
                    <textarea name="alamat" class="form-control shadow-sm" placeholder="Alamat tinggal saat ini..." rows="2"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label-custom">NISN</label>
                        <input type="text" name="nisn" class="form-control shadow-sm" placeholder="Nomor Induk Nasional">
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label-custom">Agama</label>
                        <select name="agama" class="form-select shadow-sm">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Budha">Budha</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Instansi Pendidikan</label>
                    <input type="text" name="sekolah" class="form-control shadow-sm" placeholder="Nama sekolah/kampus">
                </div>
                
                <div class="mb-5">
                    <label class="form-label-custom">Unggah Pas Foto</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="foto" class="form-control shadow-sm" accept="image/*" required>
                    </div>
                    <div class="form-text mt-2">Pastikan foto wajah terlihat jelas (Format: JPG, PNG).</div>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary w-100 shadow">
                    Finalisasi & Terbitkan Kartu
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>