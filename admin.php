<?php
// SELALU MULAI DENGAN SESSION
session_start();

// 1. Cek Apakah User Sudah Login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Cek Apakah User adalah ADMIN
if ($_SESSION['role'] != 'admin') {
    header('Location: user.php'); 
    exit();
}

// 3. Sertakan Koneksi dan Ambil Data
require 'koneksi.php';
$nama_admin = $_SESSION['nama_lengkap'];

// Ambil data STATISTIK dari DATABASE
// (Ganti query ini sesuai kebutuhan, misal SUM(total_harga) HANYA jika 'Dikonfirmasi')
$total_booking = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_reservasi) AS total FROM reservasi"))['total'];
$total_pendapatan_kotor = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM reservasi WHERE status_reservasi = 'Dikonfirmasi'"))['total'];
$total_lapangan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_lapangan) AS total FROM lapangan"))['total'];

// Ambil data RESERVASI TERBARU (JOIN 3 tabel)
$query_reservasi = "SELECT r.id_reservasi, r.tanggal_reservasi, r.jam_mulai, r.status_reservasi, 
                       u.nama_lengkap AS nama_user, l.nama_lapangan
                    FROM reservasi r
                    JOIN users u ON r.id_user = u.id
                    JOIN lapangan l ON r.id_lapangan = l.id_lapangan
                    ORDER BY r.tanggal_dibuat DESC";
$result_reservasi = mysqli_query($koneksi, $query_reservasi);

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - TENNESA</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* CSS tambahan untuk tombol aksi */
    .action-btn button { cursor: pointer; padding: 5px 10px; border-radius: 5px; border: none; font-weight: 600; }
    .btn-confirm { background-color: #28a745; color: white; }
    .btn-cancel { background-color: #dc3545; color: white; }
    .status-pending { color: orange; font-weight: bold; }
    .status-dikonfirmasi { color: green; font-weight: bold; }
    .status-dibatalkan { color: red; font-weight: bold; }
  </style>
</head>
<body>

<header>
  <a href="index.php" class="logo">🎾 TENNESA (Admin)</a>
  <nav>
    <a href="index.php">Beranda</a>
    <a href="admin.php" id="dashboard-link">Dashboard</a>
  </nav>
  <div class="auth-btn">
    <span style="margin-right: 15px;">Halo, Admin <?php echo htmlspecialchars($nama_admin); ?></span>
    <a href="logout.php" class="register">Logout</a>
  </div>
</header>

<section class="dashboard">
  <h2>Dashboard Admin</h2>
  <p>Kelola sistem reservasi TENNESA</p>

  <div class="summary">
    <div class="card">
      <h3>Total Booking</h3>
      <p><strong id="total-booking"><?php echo $total_booking; ?></strong></p>
    </div>
    <div class="card">
      <h3>Total Pendapatan</h3>
      <p><strong id="total-pendapatan">Rp <?php echo number_format($total_pendapatan_kotor ?? 0, 0, ',', '.'); ?></strong></p>
    </div>
    <div class="card">
      <h3>Total Lapangan</h3>
      <p><strong id="total-lapangan"><?php echo $total_lapangan; ?></strong></p>
    </div>
  </div>

  <h3>Kelola Data Reservasi</h3>
  <table class="data-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Lapangan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="reservasi-table-body">
      <?php if (mysqli_num_rows($result_reservasi) > 0): ?>
        <?php while ($booking = mysqli_fetch_assoc($result_reservasi)): ?>
          <tr data-id="<?php echo $booking['id_reservasi']; ?>">
            <td><?php echo $booking['id_reservasi']; ?></td>
            <td><?php echo htmlspecialchars($booking['nama_user']); ?></td>
            <td><?php echo htmlspecialchars($booking['nama_lapangan']); ?></td>
            <td><?php echo $booking['tanggal_reservasi']; ?></td>
            <td><?php echo $booking['jam_mulai']; ?></td>
            <td>
              <span class="status-<?php echo strtolower($booking['status_reservasi']); ?>">
                <?php echo $booking['status_reservasi']; ?>
              </span>
            </td>
            <td class="action-btn">
              <?php if ($booking['status_reservasi'] == 'Pending'): ?>
                <button class="btn-confirm" onclick="handleReservasi(<?php echo $booking['id_reservasi']; ?>, 'Dikonfirmasi')">Konfirmasi</button>
                <button class="btn-cancel" onclick="handleReservasi(<?php echo $booking['id_reservasi']; ?>, 'Dibatalkan')">Batalkan</button>
              <?php else: ?>
                Selesai
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" style="text-align: center;">Belum ada data reservasi.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  
  </section>

<script>
// JavaScript untuk memproses aksi Admin
function handleReservasi(idReservasi, statusBaru) {
    if (!confirm(`Yakin ingin mengubah status reservasi #${idReservasi} menjadi "${statusBaru}"?`)) {
        return;
    }

    // Kirim data ke 'mesin' PHP
    fetch('proses_admin.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            id_reservasi: idReservasi,
            status_baru: statusBaru
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            // Refresh halaman untuk melihat perubahan
            window.location.reload(); 
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi masalah koneksi.');
    });
}
</script>

</body>
</html>