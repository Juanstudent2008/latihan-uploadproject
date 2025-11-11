<?php
// koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form
$kd_mahasiswa = $_POST['kd_mahasiswa'];
$nm_mahasiswa = $_POST['nm_mahasiswa'];
$NIM = $_POST['NIM'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

// update data ke database
mysqli_query($koneksi, "UPDATE mahasiswa SET nm_mahasiswa='$nm_mahasiswa', NIM='$nim', jurusan='$jurusan', alamat='$alamat' WHERE kd_mahasiswa='$kd_mahasiswa'");

// mengalihkan halaman kembali ke index.php
header("location:index.php");
?>