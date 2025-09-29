<?php
$host = "localhost"; // atau alamat server database Anda
$user = "root";      // username database
$pass = "";          // password database
$dbname = "rekomendasi"; // nama database yang telah Anda buat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil"; // Aktifkan jika ingin melihat pesan berhasil (opsional)
}
?>