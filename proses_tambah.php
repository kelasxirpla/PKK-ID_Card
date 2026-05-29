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

    // Memasukkan data ke database (pastikan urutan kolom di tabel 'siswa' sesuai)
    $query = "INSERT INTO siswa VALUES('', '$nama', '$alamat', '$nisn', '$agama', '$sekolah', '$foto')";
    mysqli_query($conn, $query);
    
    // Setelah simpan, langsung dialihkan ke halaman pratinjau kartu
    header("Location: lihat.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tambah Data Siswa</title>
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .btn-primary { background: #1e3a8a; border: none; font-weight: 600; padding: 10px; }
        .btn-primary:hover { background: #3b82f6; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 500px;">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4">Input Data Siswa</h4>
            <form method="POST" enctype="multipart/form-data">
                <label class="small fw-bold text-muted">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control mb-3" placeholder="Contoh: Budi Santoso" required>
                
                <label class="small fw-bold text-muted">Alamat</label>
                <textarea name="alamat" class="form-control mb-3" placeholder="Alamat Lengkap" rows="2"></textarea>
                
                <div class="row">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted">NISN</label>
                        <input type="text" name="nisn" class="form-control mb-3" placeholder="10 Digit">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted">Agama</label>
                        <select name="agama" class="form-control mb-3">
                            <option>Islam</option>
                            <option>Kristen</option>
                            <option>Budha</option>
                            <option>Hindu</option>
                            <option>Konghucu</option>
                        </select>
                    </div>
                </div>

                <label class="small fw-bold text-muted">Nama Sekolah</label>
                <input type="text" name="sekolah" class="form-control mb-3" placeholder="SMK TI PEMBANGUNAN">
                
                <label class="small fw-bold text-muted">Foto Siswa (Pas Foto)</label>
                <input type="file" name="foto" class="form-control mb-4" accept="image/*" required>
                
                <button type="submit" name="submit" class="btn btn-primary w-100 shadow-sm">Simpan & Buat ID Card</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>