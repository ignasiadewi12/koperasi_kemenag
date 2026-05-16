<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php'; 

// Logika Filter Tanggal
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Koperasi Kemenag</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; }
        .nav-link { color: rgba(255,255,255,.75); }
        .nav-link.active { color: white; background: #0d6efd; }
        
        @media print {
            .sidebar, .btn, .no-print, .filter-box { display: none !important; }
            .container-fluid, .main-content { width: 100%; margin: 0; padding: 0; }
            body { background-color: white; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar shadow-sm p-3 no-print">
            <h5 class="text-center mb-4 mt-2"><i class="bi bi-shop"></i> Koperasi Kemenag</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link mb-2 rounded" href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link mb-2 rounded" href="tambah.php"><i class="bi bi-plus-circle me-2"></i> Tambah Barang</a></li>
                <li class="nav-item"><a class="nav-link mb-2 rounded" href="form_penjualan.php"><i class="bi bi-cart-plus me-2"></i> Penjualan Baru</a></li>
                <li class="nav-item"><a class="nav-link mb-2 rounded" href="rincian_pembeli.php"><i class="bi bi-people me-2"></i> Rincian Pembeli</a></li>
                <li class="nav-item"><a class="nav-link active mb-2 rounded" href="laporan.php"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan</a></li>
                <hr>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="text-center my-4">
                <h3>LAPORAN PENJUALAN KOPERASI</h3>
                <h5>Kementerian Agama Kota Kediri</h5>
                <?php if($tgl_mulai && $tgl_selesai): ?>
                    <p class="mb-0 small text-muted">Periode: <?= date('d/m/Y', strtotime($tgl_mulai)) ?> s/d <?= date('d/m/Y', strtotime($tgl_selesai)) ?></p>
                <?php endif; ?>
                <hr class="border-2 border-dark">
            </div>

            <div class="card shadow-sm mb-4 no-print filter-box">
                <div class="card-body">
                    <form method="GET" action="laporan.php" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button>
                            <a href="laporan.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                            <button onclick="window.print()" class="btn btn-success <?= (!$tgl_mulai) ? 'disabled' : '' ?>"><i class="bi bi-printer"></i> Cetak</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Pembeli</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $total_pendapatan = 0;
                            
                            // Query utama
                            $query_sql = "SELECT transaksi.*, produk.nama_barang 
                                          FROM transaksi 
                                          JOIN produk ON transaksi.id_produk = produk.id_produk";

                            // Jika filter tanggal diisi, tambahkan kondisi WHERE
                            if ($tgl_mulai && $tgl_selesai) {
                                $query_sql .= " WHERE DATE(tanggal_transaksi) BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
                            }

                            $query_sql .= " ORDER BY tanggal_transaksi ASC";
                            
                            $query = mysqli_query($koneksi, $query_sql);

                            if (mysqli_num_rows($query) > 0) {
                                while($data = mysqli_fetch_array($query)){
                                    $total_pendapatan += $data['total_bayar'];
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= date('d/m/Y', strtotime($data['tanggal_transaksi'])); ?></td>
                                    <td><?= $data['nama_pembeli']; ?></td>
                                    <td><?= $data['nama_barang']; ?></td>
                                    <td class="text-center"><?= $data['jumlah_beli']; ?></td>
                                    <td class="text-end">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php 
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada data transaksi pada periode ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                        <?php if($total_pendapatan > 0): ?>
                        <tfoot class="table-secondary fw-bold">
                            <tr>
                                <td colspan="5" class="text-center">TOTAL PENDAPATAN</td>
                                <td class="text-end">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>

                    <div class="row mt-5">
                        <div class="col-8"></div>
                        <div class="col-4 text-center">
                            <p>Kediri, <?= date('d F Y'); ?></p>
                            <p>Pengelola Koperasi,</p>
                            <br><br><br>
                            <p><strong>( ____________________ )</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>