<?php
include 'koneksi.php';

// Ambil Id_Alumni dari URL
$id = $_GET['id'];

// Query hapus data sesuai Id_Alumni
$hapus = mysqli_query($conn, "DELETE FROM alumni WHERE Id_Alumni='$id'");

if ($hapus) {
    echo "<p style='color:green;'>Data berhasil dihapus! <a href='index.php'>Kembali</a></p>";
} else {
    echo "<p style='color:red;'>Gagal menghapus data: " . mysqli_error($conn) . "</p>";
}
?>
