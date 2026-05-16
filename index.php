<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php'; 

// Statistik Stok
$stok_limit = 3;
$query_peringatan = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok <= $stok_limit");
$jumlah_menipis = mysqli_num_rows($query_peringatan);

// Statistik Total Produk dan Nilai
$res_count = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"));
$res_nilai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(harga * stok) as nilai FROM produk"));
$res_trans = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) as omzet FROM transaksi"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Koperasi Kemenag</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #212529 0%, #343a40 100%); color: white; }
        .nav-link { color: rgba(255,255,255,.7); transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,.1); border-radius: 8px; }
        
        /* Card Berwarna */
        .card-custom { border: none; border-radius: 15px; transition: transform 0.3s; }
        .card-custom:hover { transform: translateY(-5px); }
        .bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); color: white; }
        .bg-gradient-success { background: linear-gradient(45deg, #1cc88a, #13855c); color: white; }
        .bg-gradient-warning { background: linear-gradient(45deg, #f6c23e, #dda20a); color: white; }
        .bg-gradient-info { background: linear-gradient(45deg, #36b9cc, #258391); color: white; }
        
        .icon-circle { height: 50px; width: 50px; background: rgba(255,255,255,.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar shadow-sm p-3">
            <h5 class="text-center mb-4 mt-2"><i class="bi bi-layers-half"></i> E-Koperasi</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active mb-2" href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link mb-2" href="tambah.php"><i class="bi bi-plus-circle me-2"></i> Tambah Barang</a></li>
                <li class="nav-item"><a class="nav-link mb-2" href="form_penjualan.php"><i class="bi bi-cart-plus me-2"></i> Penjualan Baru</a></li>
                <li class="nav-item"><a class="nav-link mb-2" href="rincian_pembeli.php"><i class="bi bi-people me-2"></i> Rincian Pembeli</a></li>
                <li class="nav-item"><a class="nav-link mb-2" href="laporan.php"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan</a></li>
                <hr>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Ringkasan Sistem</h2>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 border"><i class="bi bi-calendar3 me-2"></i> <?= date('d M Y') ?></span>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card card-custom bg-gradient-primary shadow p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Total Produk</h6>
                                <h2 class="mb-0 fw-bold"><?= $res_count['total'] ?></h2>
                            </div>
                            <div class="icon-circle"><i class="bi bi-box-seam"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom bg-gradient-success shadow p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Nilai Barang</h6>
                                <h4 class="mb-0 fw-bold">Rp <?= number_format($res_nilai['nilai'] ?? 0, 0, ',', '.') ?></h4>
                            </div>
                            <div class="icon-circle"><i class="bi bi-currency-dollar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom bg-gradient-info shadow p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Omzet Penjualan</h6>
                                <h4 class="mb-0 fw-bold">Rp <?= number_format($res_trans['omzet'] ?? 0, 0, ',', '.') ?></h4>
                            </div>
                            <div class="icon-circle"><i class="bi bi-graph-up-arrow"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom <?= ($jumlah_menipis > 0) ? 'bg-gradient-warning' : 'bg-gradient-primary' ?> shadow p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase small">Stok Limit</h6>
                                <h2 class="mb-0 fw-bold"><?= $jumlah_menipis ?></h2>
                            </div>
                            <div class="icon-circle"><i class="bi bi-exclamation-circle"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 fw-bold text-primary">Daftar Inventaris Terkini</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produk</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY stok ASC LIMIT 10");
                                        while($data = mysqli_fetch_array($query)){
                                            $stok_class = ($data['stok'] <= $stok_limit) ? 'text-danger fw-bold' : '';
                                        ?>
                                        <tr>
                                            <td><?= $data['nama_barang'] ?></td>
                                            <td><span class="badge rounded-pill bg-light text-dark border"><?= $data['kategori'] ?></span></td>
                                            <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
                                            <td class="<?= $stok_class ?>">
                                                <?= $data['stok'] ?>
                                                <?= ($data['stok'] <= $stok_limit) ? '<i class="bi bi-arrow-down-short"></i>' : '' ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="edit.php?id=<?= $data['id_produk'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 text-center">
                            <h6 class="m-0 fw-bold text-dark">Sebaran Kategori</h6>
                        </div>
                        <div class="card-body">
                            <?php 
                            $kat_res = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as jml FROM produk GROUP BY kategori");
                            $colors = ['bg-primary', 'bg-success', 'bg-warning', 'bg-info', 'bg-danger', 'bg-dark'];
                            $i = 0;
                            while($kat = mysqli_fetch_array($kat_res)){
                            ?>
                            <div class="mb-3">
                                <div class="small fw-bold"><?= $kat['kategori'] ?> <span class="float-end"><?= $kat['jml'] ?> Item</span></div>
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar <?= $colors[$i % 6] ?>" style="width: <?= ($kat['jml']/$res_count['total'])*100 ?>%"></div>
                                </div>
                            </div>
                            <?php $i++; } ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>