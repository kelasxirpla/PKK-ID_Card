<?php
// Memulai session
session_start();

// Menghapus semua data session yang ada
session_unset();

// Menghancurkan session secara total
session_destroy();

// Mengalihkan halaman ke login.php
header("Location: login.php");
exit();
?>