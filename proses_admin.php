<?php
// Selalu mulai session
session_start();
require 'koneksi.php';
header('Content-Type: application/json');

// 1. Validasi Keamanan: Pastikan user login DAN dia adalah ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Akses ditolak. Anda bukan admin.'
    ]);
    exit();
}

// 2. Ambil data JSON yang dikirim oleh Fetch
$data = json_decode(file_get_contents('php://input'), true);

// 3. Validasi input
if (empty($data['id_reservasi']) || empty($data['status_baru'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap.'
    ]);
    exit();
}

$id_reservasi = (int)$data['id_reservasi'];
$status_baru = $data['status_baru'];

// 4. Update status di database 'reservasi'
$query = "UPDATE reservasi SET status_reservasi = ? WHERE id_reservasi = ?";
$stmt = mysqli_prepare($koneksi, $query);
// 's' = string (status_baru), 'i' = integer (id_reservasi)
mysqli_stmt_bind_param($stmt, "si", $status_baru, $id_reservasi);

if (mysqli_stmt_execute($stmt)) {
    // (Opsional) Kirim notifikasi ke user bahwa statusnya berubah
    // ... (bisa ditambahkan nanti) ...

    echo json_encode([
        'status' => 'success',
        'message' => 'Status reservasi berhasil diperbarui!'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui database.'
    ]);
}

mysqli_close($koneksi);
?>