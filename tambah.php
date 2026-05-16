<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php'; 

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_barang'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $query = "INSERT INTO produk (nama_barang, harga, stok, kategori) 
              VALUES ('$nama', '$harga', '$stok', '$kategori')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambah!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Koperasi Kemenag</title>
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
        <!-- Sidebar yang Konsisten -->
        <nav class="col-md-2 d-none d-md-block sidebar shadow-sm p-3">
            <h5 class="text-center mb-4 mt-2"><i class="bi bi-shop"></i> Koperasi Kemenag</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="index.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active mb-2 rounded" href="tambah.php">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="form_penjualan.php">
                        <i class="bi bi-cart-plus me-2"></i> Penjualan Baru
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link mb-2 rounded" href="rincian_pembeli.php">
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

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Tambah Barang Baru</h1>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang..." required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <select name="kategori" class="form-select">
                                        <option value="Alat Tulis">Alat Tulis</option>
                                        <option value="Pakaian">Pakaian</option>
                                        <option value="Makanan">Makanan</option>
                                        <option value="Minuman">Minuman</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Harga Jual</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga" class="form-control" placeholder="0" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Stok Awal</label>
                                        <input type="number" name="stok" class="form-control" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <button type="submit" name="simpan" class="btn btn-success shadow-sm">
                                        <i class="bi bi-check-circle me-1"></i> Simpan Data Produk
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                                </div>
                            </form>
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