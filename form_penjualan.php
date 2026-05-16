<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
}
include 'koneksi.php'; 

if (isset($_POST['proses'])) {
    $pembeli  = $_POST['nama_pembeli'];
    $id_produk = $_POST['id_produk'];
    $jumlah   = $_POST['jumlah_beli'];

    // 1. Ambil harga dan stok barang saat ini
    $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
    $data_p = mysqli_fetch_array($produk);
    
    $total_bayar = $data_p['harga'] * $jumlah;
    $stok_baru   = $data_p['stok'] - $jumlah;

    if ($data_p['stok'] < $jumlah) {
        echo "<script>alert('Gagal! Stok tidak mencukupi.'); window.location='form_penjualan.php';</script>";
    } else {
        // 2. Simpan ke tabel transaksi
        mysqli_query($koneksi, "INSERT INTO transaksi (nama_pembeli, id_produk, jumlah_beli, total_bayar) 
                                VALUES ('$pembeli', '$id_produk', '$jumlah', '$total_bayar')");
        
        // 3. Update stok di tabel produk
        mysqli_query($koneksi, "UPDATE produk SET stok = '$stok_baru' WHERE id_produk = '$id_produk'");

        echo "<script>alert('Transaksi Berhasil!'); window.location='rincian_pembeli.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penjualan - Koperasi Kemenag</title>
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
                <li class="nav-item">
                    <a class="nav-link active mb-2 rounded" href="form_penjualan.php">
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
                <h1 class="h2">Input Penjualan Baru</h1>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i> Form Transaksi</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Pembeli / Staf Kemenag</label>
                                    <input type="text" name="nama_pembeli" class="form-control" placeholder="Masukkan nama lengkap..." required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih Barang</label>
                                    <!-- Menambahkan atribut data-stok pada option untuk dibaca JavaScript -->
                                    <select name="id_produk" id="id_produk" class="form-select" required onchange="updateMaxStok()">
                                        <option value="" data-stok="0">-- Cari Barang --</option>
                                        <?php 
                                        $brg = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_barang ASC");
                                        while($b = mysqli_fetch_array($brg)){
                                            echo "<option value='".$b['id_produk']."' data-stok='".$b['stok']."'>".$b['nama_barang']." (Stok: ".$b['stok'].")</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Jumlah Beli</label>
                                    <input type="number" name="jumlah_beli" id="jumlah_beli" class="form-control" min="1" placeholder="0" required>
                                    <div id="stokHelp" class="form-text text-danger" style="display:none;">Jumlah melebihi stok tersedia!</div>
                                </div>
                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" name="proses" id="btnSimpan" class="btn btn-success shadow-sm">
                                        <i class="bi bi-save2 me-1"></i> Simpan Transaksi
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

<!-- Tambahan JavaScript untuk validasi stok otomatis -->
<script>
function updateMaxStok() {
    const selectBarang = document.getElementById('id_produk');
    const inputJumlah = document.getElementById('jumlah_beli');
    const warning = document.getElementById('stokHelp');
    const btnSimpan = document.getElementById('btnSimpan');
    
    // Ambil nilai stok dari atribut data-stok yang dipilih
    const stokTersedia = parseInt(selectBarang.options[selectBarang.selectedIndex].getAttribute('data-stok'));
    
    // Set nilai maksimal pada input jumlah
    inputJumlah.max = stokTersedia;
    
    // Validasi saat input diketik
    inputJumlah.oninput = function() {
        if (parseInt(this.value) > stokTersedia) {
            warning.style.display = 'block';
            btnSimpan.disabled = true;
        } else {
            warning.style.display = 'none';
            btnSimpan.disabled = false;
        }
    };
}
</script>

</body>
</html>