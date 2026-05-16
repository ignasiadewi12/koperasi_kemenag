<?php
session_start();
// Proteksi halaman: jika belum login, kembalikan ke halaman login
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php';

// 1. Ambil ID dari URL
$id = $_GET['id'];

// 2. Ambil data barang berdasarkan ID tersebut
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
$data  = mysqli_fetch_array($query);

// 3. Proses Update jika tombol Simpan diklik
if (isset($_POST['update'])) {
    $nama     = $_POST['nama_barang'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $update = mysqli_query($koneksi, "UPDATE produk SET 
                nama_barang = '$nama', 
                harga = '$harga', 
                stok = '$stok', 
                kategori = '$kategori' 
                WHERE id_produk = '$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Gagal mengupdate: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Koperasi Kemenag</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; }
        .nav-link { color: rgba(255,255,255,.75); }
        .nav-link:hover { color: white; background: rgba(255,255,255,.1); }
        .nav-link.active { color: white; background: #0d6efd; }
        .card { border: none; border-radius: 10px; }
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

        <!-- Konten Utama -->
        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Data Barang</h1>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Form Update Produk</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <select name="kategori" class="form-select">
                                        <option value="Alat Tulis" <?= ($data['kategori'] == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
                                        <option value="Pakaian" <?= ($data['kategori'] == 'Pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                                        <option value="Makanan" <?= ($data['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                        <option value="Minuman" <?= ($data['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                        <option value="Lainnya" <?= ($data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Harga Jual</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Stok Barang</label>
                                        <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <button type="submit" name="update" class="btn btn-primary shadow-sm">
                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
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