<?php
$host = 'localhost';
$user = 'root';
$pass = '';

// Koneksi tanpa pilih DB dulu
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Buat Database
$sql = "CREATE DATABASE IF NOT EXISTS db_buku_tamu";
if (mysqli_query($conn, $sql)) {
    echo "Database 'db_buku_tamu' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error create DB: " . mysqli_error($conn) . "<br>";
}

// Pilih Database
mysqli_select_db($conn, 'db_buku_tamu');

// Buat Tabel
$sql = "CREATE TABLE IF NOT EXISTS guests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel 'guests' berhasil dibuat atau sudah ada.<br>";
    echo "<br><a href='index.php' style='padding:10px 20px; background:#4a90e2; color:white; text-decoration:none; border-radius:5px;'>Kembali ke Buku Tamu</a>";
} else {
    echo "Error create table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>