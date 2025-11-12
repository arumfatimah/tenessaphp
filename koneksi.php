<?php
// Konfigurasi Database
$db_host = 'localhost'; // Nama host
$db_user = 'root';      // Username database (default XAMPP adalah 'root')
$db_pass = '';          // Password database (default XAMPP kosong)
$db_name = 'tennesaaa'; // BENAR

// Membuat koneksi
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan script
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
// Jika koneksi berhasil, file ini siap dipakai
?>