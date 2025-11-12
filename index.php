<?php
// Mulai session di setiap halaman!
session_start();
require 'koneksi.php';

// Ambil data lapangan dari DATABASE
$result_lapangan = mysqli_query($koneksi, "SELECT * FROM lapangan");
$lapangan_list = mysqli_fetch_all($result_lapangan, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TENNESA - Booking Lapangan Tennis</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <a href="index.php" class="logo">🎾 TENNESA</a>
  <nav>
    <a href="index.php" id="beranda-link">Beranda</a>
    <a href="tentang.php">Tentang</a>
    
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin.php' : 'user.php'; ?>" id="dashboard-link">Dashboard</a>
    <?php endif; ?>

  </nav>
  <div class="auth-btn">
    <?php if (isset($_SESSION['user_id'])): ?>
        <span style="margin-right: 15px;">Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
        <a href="logout.php" class="register">Logout</a>
    <?php else: ?>
        <a href="login.php" class="login">Login</a>
        <a href="register.php" class="register">Register</a>
    <?php endif; ?>
  </div>
</header>

<section class="hero">
  <div class="content">
    <h1>Booking Lapangan Tennis Terbaik</h1>
    <p>Nikmati pengalaman bermain tennis di fasilitas modern dengan sistem reservasi mudah dan cepat.</p>
    <a href="user.php" class="btn">Booking Sekarang</a>
  </div>
</section>

<section class="stats"> ... </section>

<section class="lapangan">
  <h2>Lapangan Kami</h2>
  <p class="subtitle">Pilih dari berbagai lapangan tennis berkualitas tinggi dengan fasilitas lengkap untuk pengalaman bermain yang optimal.</p>
  <div class="lapangan-list" id="home-lapangan-list">
    <?php if (count($lapangan_list) > 0): ?>
      <?php foreach ($lapangan_list as $lapangan): ?>
        <div class="lapangan-item">
          <div class="item-header">
            <h3><?php echo htmlspecialchars($lapangan['nama_lapangan']); ?></h3>
            <span class="status-badge <?php echo $lapangan['status'] == 'Tersedia' ? 'tersedia' : 'penuh'; ?>">
              <?php echo $lapangan['status']; ?>
            </span>
          </div>
          <div class="item-footer">
            <div class="price-info">
              <p>Harga per jam</p>
              <p class="price">Rp <?php echo number_format($lapangan['harga_per_jam'], 0, ',', '.'); ?></p>
            </div>
            <?php if ($lapangan['status'] == 'Tersedia'): ?>
              <a href="user.php" class="btn-submit" style="width: auto; text-decoration: none;">Book Now</a>
            <?php else: ?>
              <button class="btn-submit" style="background-color: #ccc; cursor: not-allowed;" disabled>Penuh</button>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Saat ini tidak ada lapangan yang tersedia.</p>
    <?php endif; ?>
  </div>
</section>

<footer> ... </footer>

<script src="script.js"></script> 

</body>
</html>