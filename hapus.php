<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query untuk menghapus data
$query = "DELETE FROM produk WHERE id_produk = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Barang berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>