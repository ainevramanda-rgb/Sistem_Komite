<?php
session_start();
include 'koneksi.php';

$nisn = isset($_GET['nisn']) ? mysqli_real_escape_string($koneksi, $_GET['nisn']) : '';

// 1. Ambil data siswa berdasarkan NISN
$query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn = '$nisn'");
if (!$query_siswa) {
    die("Query Error: " . mysqli_error($koneksi));
}
$data_siswa = mysqli_fetch_assoc($query_siswa);

// 2. Daftar bulan dalam setahun
$bulan_array = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// 3. Ambil data pembayaran kas siswa jika datanya ada
$data_pembayaran = [];
if ($data_siswa) {
    $query_bayar = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE nisn = '$nisn'");
    while ($row = mysqli_fetch_assoc($query_bayar)) {
        // Menyimpan status berdasarkan bulan, contoh: $data_pembayaran['Januari'] = 'LUNAS'
        $data_pembayaran[$row['bulan']] = $row['status'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pembayaran - Sistem Komite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">📁 Sistem Komite <span class="badge bg-secondary">TU</span></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Pembayaran</a>
                <a class="nav-link active" href="siswa.php">Data Siswa</a>
                <span class="navbar-text text-white ms-3">👤 Petugas: Staf Administrasi TU</span>
                <a class="btn btn-danger btn-sm ms-3" href="logout.php">Keluar</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm border-0 p-4">
            <?php if ($data_siswa): ?>
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"><?php echo htmlspecialchars($data_siswa['nama_siswa']); ?></h3>
                    <p class="text-muted">NISN: <?php echo htmlspecialchars($data_siswa['nisn']); ?> | Kelas: <?php echo htmlspecialchars($data_siswa['kelas']); ?></p>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Bulan</th>
                                <th>Status Pembayaran Kas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bulan_array as $bulan): ?>
                                <?php 
                                    // Cek apakah bulan ini sudah ada statusnya di database, jika tidak set 'BELUM BAYAR'
                                    $status = isset($data_pembayaran[$bulan]) ? $data_pembayaran[$bulan] : 'BELUM BAYAR';
                                    
                                    // Menentukan warna badge (Hijau jika LUNAS, Merah jika BELUM BAYAR)
                                    $badge_class = ($status == 'LUNAS') ? 'bg-success' : 'bg-danger';
                                ?>
                                <tr>
                                    <td><?php echo $bulan; ?></td>
                                    <td>
                                        <span class="badge <?php echo $badge_class; ?> px-3 py-2">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Data siswa tidak ditemukan atau NISN <strong><?php echo htmlspecialchars($nisn); ?></strong> belum terdaftar di database.
                </div>
            <?php endif; ?>
            <div class="mt-3">
                <a href="siswa.php" class="btn btn-secondary btn-sm">← Kembali ke Data Siswa</a>
            </div>
        </div>
    </div>
</body>
</html>