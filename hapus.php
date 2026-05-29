<?php
include 'koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file foto dulu supaya bisa dihapus dari folder img
    $data = mysqli_query($conn, "SELECT foto FROM siswa WHERE id = '$id'");
    $row = mysqli_fetch_array($data);
    $foto = $row['foto'];

    // 2. Hapus file foto dari folder img (biar folder gak penuh sampah)
    if (file_exists("img/" . $foto)) {
        unlink("img/" . $foto);
    }

    // 3. Hapus data dari database
    $query = "DELETE FROM siswa WHERE id = '$id'";
    $hapus = mysqli_query($conn, $query);

    if ($hapus) {
        // Balik lagi ke halaman lihat.php setelah berhasil hapus
        header("Location: lihat.php");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    // Kalau nggak ada ID, balik ke halaman utama
    header("Location: lihat.php");
}
?>