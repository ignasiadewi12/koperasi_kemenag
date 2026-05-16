<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Pembeli - Koperasi Kemenag</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; }
        .nav-link { color: rgba(255,255,255,.75); }
        .nav-link:hover { color: white; background: rgba(255,255,255,.1); }
        .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigasi -->
        <nav class="col-md-2 d-none d-md-block sidebar shadow-sm p-3">
            <h5 class="text-center mb-4 mt-2"><i class="bi bi-shop"></i> Koperasi Kemenag</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="index.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="tambah.php">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Barang
                    </a>
                </li>
                <!-- INI MENU YANG TADI BELUM ADA, SEKARANG SUDAH MASUK -->
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="form_penjualan.php">
                        <i class="bi bi-cart-plus me-2"></i> Penjualan Baru
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active mb-2 rounded" href="rincian_pembeli.php">
                        <i class="bi bi-people me-2"></i> Rincian Pembeli
                    </a>
                </li>
                <hr>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </a>
                </li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Rincian Pembeli</h1>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pembeli</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // Query JOIN untuk mengambil nama barang dari tabel produk
                                $sql = "SELECT transaksi.*, produk.nama_barang 
                                        FROM transaksi 
                                        JOIN produk ON transaksi.id_produk = produk.id_produk 
                                        ORDER BY tanggal_transaksi DESC";
                                $query = mysqli_query($koneksi, $sql);
                                while($data = mysqli_fetch_array($query)){
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($data['tanggal_transaksi'])); ?></td>
                                    <td><strong><?= $data['nama_pembeli']; ?></strong></td>
                                    <td><?= $data['nama_barang']; ?></td>
                                    <td><?= $data['jumlah_beli']; ?></td>
                                    <td><span class="text-success fw-bold">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></span></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>