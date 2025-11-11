<?php
// koneksi database
include 'koneksi.php';

// menangkap data kd_mahasiswa yang dikirim dari url
$kd_mahasiswa = $_GET['kd'];

// menghapus data dari database
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE kd_mahasiswa='$kd_mahasiswa'");

// mengalihkan halaman kembali ke index.php
header("location:index.php");
?>