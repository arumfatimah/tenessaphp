<?php
// SELALU MULAI DENGAN SESSION_START SAAT BEKERJA DENGAN LOGIN
session_start();

// Sertakan file koneksi di awal
require 'koneksi.php';

// Jika user sudah login, tendang ke halaman yang sesuai
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin.php');
    } else {
        // PERBAIKAN 1: Diarahkan ke user.php, BUKAN user.html
        header('Location: user.php'); 
    }
    exit();
}

// Cek apakah tombol login ditekan
if (isset($_POST['login_submit'])) {
    
    // Ambil data (tambahkan mysqli_real_escape_string)
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    // 1. Cari user berdasarkan email
    $query = "SELECT id, nama_lengkap, email, password, role FROM users WHERE email = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Cek apakah emailnya ada
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // 2. Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Jika password cocok
            
            // 3. Simpan data user ke SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            
            // 4. Arahkan (redirect) berdasarkan role
            if ($user['role'] == 'admin') {
                header('Location: admin.php');
            } else {
                // PERBAIKAN 2: Diarahkan ke user.php, BUKAN user.html
                header('Location: user.php');
            }
            exit();
            
        } else {
            // Jika password salah
            $error_msg = "Email atau Password salah.";
        }
    } else {
        // Jika email tidak ditemukan
        $error_msg = "Email atau Password salah.";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - TENNESA</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<header>
    <div class="logo">🎾 TENNESA</div>
    <nav>
        <a href="index.html">Beranda</a>
        <a href="tentang.html">Tentang</a>
    </nav>
    <div class="auth-btn">
        <a href="login.php" class="login">Login</a>
        <a href="register.php" class="register">Register</a>
    </div>
</header>

<div class="form-container">
    <h2>Masuk ke TENNESA</h2>
    <p style="text-align:center;margin-bottom:20px;">Silakan masuk ke akun Anda untuk melanjutkan</p>

    <?php if (isset($error_msg)): ?>
        <div style="color: red; font-weight: bold; text-align: center; background: #ffe6e6; padding: 10px; border: 1px solid red; border-radius: 4px; margin-bottom: 15px;">
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login_submit">Masuk</button>
    </form>
    <p style="text-align:center;margin-top:12px;">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>

    <div style="margin-top:20px;background:#f5f5f5;padding:12px;border-radius:8px;">
        <strong>Demo Account:</strong>
        <p>Admin: (email admin kamu)</p>
        <p>User: (email user kamu)</p>
        <p>Password: (password kamu)</p>
    </div>
</div>

<script src="script.js"></script>
<script>
    const currentLocation = location.href;
    const menuItems = document.querySelectorAll('nav a');
    menuItems.forEach(item => {
        if (item.href === currentLocation) {
            item.classList.add('active');
        }
    });
</script>
</body>
</html>