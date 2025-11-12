<?php
// 1. Sertakan file koneksi.php
require 'koneksi.php';

// Cek apakah tombol 'Daftar' sudah ditekan
if (isset($_POST['daftar_submit'])) {
    
    // 2. Ambil data dari form
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $konfirmasi_password = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);
    
    // Inisialisasi variabel untuk pesan
    $error = array();

    // 3. Validasi Sisi Server
    if (empty($nama_lengkap) || empty($email) || empty($no_hp) || empty($password) || empty($konfirmasi_password)) {
        $error[] = "Semua kolom wajib diisi!";
    }
    if ($password !== $konfirmasi_password) {
        $error[] = "Password dan Konfirmasi Password tidak cocok.";
    }
    if (strlen($password) < 6) {
        $error[] = "Password harus minimal 6 karakter.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Format email tidak valid.";
    }

    // 4. Cek apakah email sudah terdaftar
    $stmt_cek = mysqli_prepare($koneksi, "SELECT email FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $email);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek); 

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
        $error[] = "Email ini sudah terdaftar. Silakan gunakan email lain.";
    }
    mysqli_stmt_close($stmt_cek); 

    // 5. Proses Data Jika Tidak Ada Kesalahan
    if (count($error) === 0) {
        // Enkripsi password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Buat role default
        $role_default = 'user';
        
        // Buat query INSERT
        $query = "INSERT INTO users (nama_lengkap, email, no_hp, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($koneksi, $query);
        
        mysqli_stmt_bind_param($stmt_insert, "sssss", $nama_lengkap, $email, $no_hp, $hashed_password, $role_default);
        
        if (mysqli_stmt_execute($stmt_insert)) {
            // PERMINTAAN BARU KAMU:
            // Jika berhasil, langsung arahkan ke halaman login
            header('Location: login.php');
            exit();

        } else {
            $pesan_error = "Terjadi kesalahan pada server. Gagal mendaftar.";
        }
        mysqli_stmt_close($stmt_insert);

    } else {
        $pesan_error = "Terdapat kesalahan:<br>". implode("<br>", $error);
    }
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - TENNESA</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<header>
    <div class="logo">🎾 TENNESA</div>
    <nav>
        <a href="index.php">Beranda</a> <a href="tentang.php">Tentang</a> </nav>
    <div class="auth-btn">
        <a href="login.php" class="login">Login</a> <a href="register.php" class="register">Register</a>
    </nav>
</header>

<div class="form-container">
    <h2>Daftar TENNESA</h2>
    <p style="text-align:center;margin-bottom:20px;">Buat akun baru untuk mulai booking lapangan tennis</p>
    
    <?php if (isset($pesan_error)): ?>
        <div style="color: red; font-weight: bold; text-align: left; background: #ffe6e6; padding: 12px; border: 1px solid red; border-radius: 4px; margin-bottom: 15px;">
            <?php echo $pesan_error; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="no_hp" placeholder="No. HP" required>
        <input type="password" name="password" placeholder="Password (minimal 6 karakter)" required>
        <input type="password" name="konfirmasi_password" placeholder="Konfirmasi Password" required>
        <button type="submit" name="daftar_submit">Daftar</button>
    </form>
    <p style="text-align:center;margin-top:12px;">Sudah punya akun? <a href="login.php">Masuk sekarang</a></p> </div>

</body>
</html>