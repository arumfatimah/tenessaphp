<?php
// SELALU MULAI DENGAN SESSION
session_start();

// 1. Cek Apakah User Sudah Login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, tendang ke halaman login
    header('Location: login.php');
    exit();
}

// 2. Cek Role (Jika admin, lempar ke admin.php)
if ($_SESSION['role'] == 'admin') {
    header('Location: admin.php');
    exit();
}

// 3. Sertakan Koneksi dan Ambil Data
require 'koneksi.php';
$id_user = $_SESSION['user_id'];
$nama_user = $_SESSION['nama_lengkap'];

// Ambil Data Profil
$stmt_profil = mysqli_prepare($koneksi, "SELECT nama_lengkap, email, no_hp, role FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt_profil, "i", $id_user);
mysqli_stmt_execute($stmt_profil);
$profil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_profil));

// Ambil Data Lapangan
$result_lapangan = mysqli_query($koneksi, "SELECT id_lapangan, nama_lapangan, harga_per_jam, status FROM lapangan");
$lapangan_list = mysqli_fetch_all($result_lapangan, MYSQLI_ASSOC);

// Ambil Data Riwayat
$query_riwayat = "SELECT r.tanggal_reservasi, r.jam_mulai, r.durasi, r.total_harga, r.status_reservasi, l.nama_lapangan
                  FROM reservasi r
                  JOIN lapangan l ON r.id_lapangan = l.id_lapangan
                  WHERE r.id_user = ?
                  ORDER BY r.tanggal_dibuat DESC";
$stmt_riwayat = mysqli_prepare($koneksi, $query_riwayat);
mysqli_stmt_bind_param($stmt_riwayat, "i", $id_user);
mysqli_stmt_execute($stmt_riwayat);
$riwayat_list = mysqli_fetch_all(mysqli_stmt_get_result($stmt_riwayat), MYSQLI_ASSOC);

// Ambil Data Notifikasi
$query_notif = "SELECT pesan, status_baca, tanggal_kirim FROM notifikasi WHERE id_user = ? ORDER BY tanggal_kirim DESC";
$stmt_notif = mysqli_prepare($koneksi, $query_notif);
mysqli_stmt_bind_param($stmt_notif, "i", $id_user);
mysqli_stmt_execute($stmt_notif);
$notifikasi_list = mysqli_fetch_all(mysqli_stmt_get_result($stmt_notif), MYSQLI_ASSOC);

mysqli_close($koneksi); // Tutup koneksi setelah selesai ambil data
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - TENNESA</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="user-style.css"> 
</head>
<body>
<header>
    <a href="index.html" class="logo">🎾 TENNESA</a>
    <nav>
        <a href="index.html" id="beranda-link">Beranda</a>
        <a href="tentang.html">Tentang</a>
        <a href="user.php" id="dashboard-link">Dashboard</a>
    </nav>
    <div class="auth-btn">
        <span style="margin-right: 15px; color: #333;">Halo, <?php echo htmlspecialchars($nama_user); ?></span>
        <a href="logout.php" class.="register">Logout</a>
    </div>
</header>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2 id="welcome-message">Dashboard User</h2>
        <p>Selamat datang kembali, <?php echo htmlspecialchars($nama_user); ?>!</p>
    </div>

    <div class="tabs-container">
        <a class="tab active" data-tab="reservasi">📅 Reservasi</a>
        <a class="tab" data-tab="profil">👤 Profil</a>
        <a class="tab" data-tab="riwayat">🕑 Riwayat</a>
        <a class="tab" data-tab="notifikasi">🔔 Notifikasi</a>
    </div>

    <div class="tab-content active" id="reservasi">
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-header"><h3>Buat Reservasi Baru</h3><p>Pilih tanggal, jam, dan lapangan</p></div>
                <div class="card-content">
                    <form id="booking-form"> 
                        <div class="form-group"><label for="tanggal">Tanggal</label><input type="date" id="tanggal" name="tanggal" required></div>
                        <div class="form-group"><label for="lapangan">Lapangan</label><select id="lapangan" name="id_lapangan" required><option value="">Pilih lapangan</option></select></div>
                        <div class="form-group"><label for="jam">Jam Mulai</label><select id="jam" name="jam_mulai" required><option value="">Pilih jam</option><option>08:00</option><option>09:00</option><option>10:00</option><option>11:00</option><option>14:00</option><option>15:00</option><option>16:00</option><option>19:00</option><option>20:00</option></select></div>
                        <div class="form-group"><label for="durasi">Durasi (jam)</label><select id="durasi" name="durasi" required><option value="1">1 jam</option><option value="2">2 jam</option></select></div>
                        <button type="submit" class="btn-submit">Buat Reservasi</button>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3>Ketersediaan Lapangan</h3><p>Status lapangan hari ini</p></div>
                <div class="card-content">
                    <div class="availability-list" id="availability-list">
                        </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-content" id="profil">
        <div class="card">
            <div class="card-header"><h3>Profil Saya</h3><p>Kelola informasi pribadi Anda</p></div>
            <div class="card-content">
                <form id="profile-form">
                    <div class="profile-grid">
                        <div class="form-group"><label>Nama Lengkap</label><input type="text" id="profile-name" class="profile-field" value="<?php echo htmlspecialchars($profil['nama_lengkap']); ?>"></div>
                        <div class="form-group"><label>Email</label><input type="email" id="profile-email" class="profile-field" value="<?php echo htmlspecialchars($profil['email']); ?>" disabled></div>
                        <div class="form-group"><label>No. HP</label><input type="tel" id="profile-phone" class="profile-field" value="<?php echo htmlspecialchars($profil['no_hp']); ?>"></div>
                        <div class="form-group"><label>Role</label><input type="text" id="profile-role" class="profile-field" value="<?php echo htmlspecialchars($profil['role']); ?>" disabled></div>
                    </div>
                    <button type="submit" class="btn-dark">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-content" id="riwayat">
        <div class="card">
            <div class="card-header"><h3>Riwayat Booking</h3><p>Daftar reservasi yang pernah Anda buat</p></div>
            <div class="card-content">
                <div class="history-list" id="history-list">
                    <p>Memuat riwayat...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-content" id="notifikasi">
        <div class="card">
            <div class="card-header"><h3>Notifikasi</h3><p>Semua notifikasi untuk Anda</p></div>
            <div class="card-content">
                <div class="notification-list" id="notification-list">
                    <p>Memuat notifikasi...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// === Data dari PHP (menggantikan localStorage) ===
// Data ini "disuntikkan" oleh PHP saat halaman dimuat
const currentUser = <?php echo json_encode($profil); ?>;
const courts = <?php echo json_encode($lapangan_list); ?>;
const bookings = <?php echo json_encode($riwayat_list); ?>;
const notifications = <?php echo json_encode($notifikasi_list); ?>;


document.addEventListener("DOMContentLoaded", () => {
    // === Bagian Tab ===
    const tabs = document.querySelectorAll(".tab");
    const contents = document.querySelectorAll(".tab-content");
    tabs.forEach(tab => {
        tab.addEventListener("click", (e) => {
            e.preventDefault();
            tabs.forEach(t => t.classList.remove("active"));
            contents.forEach(c => c.classList.remove("active"));
            tab.classList.add("active");
            document.getElementById(tab.dataset.tab).classList.add("active");
        });
    });

    // === Bagian Profil ===
    // Data profil sudah diisi langsung oleh PHP di 'value' input
    const profileForm = document.getElementById('profile-form');
    profileForm.addEventListener('submit', (e) => {
        e.preventDefault();

        // 1. Kumpulkan data dari form profil
        const formData = {
            nama_lengkap: document.getElementById('profile-name').value,
            no_hp: document.getElementById('profile-phone').value
        };

        // 2. Kirim data ke 'proses_profil.php'
        fetch('profil.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            // 3. Tampilkan hasil dari server
            alert(data.message); // Tampilkan pesan sukses atau error

            if (data.status === 'success') {
                // 4. Update nama di header "Halo, ..." secara real-time
                const headerName = document.querySelector('.auth-btn span');
                if (headerName) {
                    headerName.textContent = `Halo, ${data.new_name}`;
                }
                // Update juga nama di welcome message dashboard
                const welcomeMsg = document.querySelector('.dashboard-header p');
                if(welcomeMsg) {
                    welcomeMsg.textContent = `Selamat datang kembali, ${data.new_name}!`;
                }
            }
        })
        .catch(error => {
            // 5. Tangani jika ada error jaringan
            console.error('Error:', error);
            alert('Terjadi masalah koneksi. Coba lagi.');
        });
    });

    // === Bagian Reservasi & Ketersediaan ===
    const bookingForm = document.getElementById('booking-form');
    const lapanganSelect = document.getElementById('lapangan');
    const availabilityList = document.getElementById('availability-list');
    const tanggalInput = document.getElementById('tanggal');
    
    // Set tanggal minimal hari ini
    const today = new Date().toISOString().split('T')[0];
    tanggalInput.setAttribute('min', today);

    // Muat daftar lapangan di form dan list ketersediaan
    const loadCourts = () => {
        // Form
        lapanganSelect.innerHTML = '<option value="">Pilih lapangan</option>';
        courts.filter(c => c.status === 'Tersedia').forEach(court => {
            const option = document.createElement('option');
            // Sesuaikan dengan nama kolom database
            option.value = court.id_lapangan; 
            option.textContent = `${court.nama_lapangan} - Rp ${parseFloat(court.harga_per_jam).toLocaleString('id-ID')}/jam`;
            lapanganSelect.appendChild(option);
        });

        // List Ketersediaan
        availabilityList.innerHTML = '';
        courts.forEach(court => {
            const item = document.createElement('div');
            item.className = 'court-item';
            item.innerHTML = `
                <div class="court-info">
                    <p><strong>${court.nama_lapangan}</strong></p>
                    <p class="price">Rp ${parseFloat(court.harga_per_jam).toLocaleString('id-ID')}/jam</p>
                </div>
                <span class="status-badge ${court.status === 'Tersedia' ? 'tersedia' : 'penuh'}">${court.status}</span>
            `;
            availabilityList.appendChild(item);
        });
    };

    // Handle submit form reservasi (Versi 2.0 dengan Fetch)
    bookingForm.addEventListener('submit', (e) => {
        e.preventDefault(); 

        const formData = {
            tanggal: document.getElementById('tanggal').value,
            id_lapangan: document.getElementById('lapangan').value,
            jam_mulai: document.getElementById('jam').value,
            durasi: document.getElementById('durasi').value
        };

        // Kirim data ke 'proses_reservasi.php'
        fetch('proses_reservasi.php', { // Pastikan kamu punya file ini!
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message); // Tampilkan pesan dari server
            
            if (data.status === 'success') {
                // Refresh halaman untuk melihat riwayat baru
                window.location.reload(); 
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi masalah koneksi. Coba lagi.');
        });
    });
    // === Bagian Riwayat ===
    const historyList = document.getElementById('history-list');
    const loadHistory = () => {
        historyList.innerHTML = '';
        if (bookings.length === 0) {
            historyList.innerHTML = '<p>Tidak ada riwayat booking.</p>';
            return;
        }
        bookings.forEach(booking => { // Data 'bookings' dari PHP
            const item = document.createElement('div');
            item.className = 'history-item';
            item.innerHTML = `
                <div class="history-details">
                    <p><strong>${booking.nama_lapangan}</strong></p>
                    <p class="detail-meta">${booking.tanggal_reservasi} • ${booking.jam_mulai} • ${booking.durasi} jam</p>
                    <p class="detail-price">Total Rp. ${parseFloat(booking.total_harga).toLocaleString('id-ID')}</p>
                </div>
                <div class="history-status">
                    <span class="status-badge aktif">${booking.status_reservasi}</span>
                </div>
            `;
            historyList.appendChild(item);
        });
    };
    
    // === Bagian Notifikasi ===
    const notificationList = document.getElementById('notification-list');
    const loadNotifications = () => {
        notificationList.innerHTML = '';
        if (notifications.length === 0) {
            notificationList.innerHTML = '<p>Tidak ada notifikasi baru.</p>';
            return;
        }
        notifications.forEach(notif => { // Data 'notifications' dari PHP
            const item = document.createElement('div');
            item.className = 'notification-item';
            item.innerHTML = `
                <h4>Notifikasi</h4> 
                <p>${notif.pesan}</p>
                <p class="timestamp">${new Date(notif.tanggal_kirim).toLocaleString('id-ID')}</p>
            `;
            notificationList.appendChild(item);
        });
    };

    // === Panggil Semua Fungsi Load Awal ===
    // (loadProfile tidak perlu, krn data di-echo langsung)
    loadCourts();
    loadHistory();
    loadNotifications();
});
</script>
</body>
</html>