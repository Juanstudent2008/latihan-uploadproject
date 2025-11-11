<?php
include 'koneksi.php';

$kd_mahasiswa = $_POST['kd_mahasiswa'];
$nm_mahasiswa = $_POST['nm_mahasiswa'];
$nim = $_POST['NIM'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "INSERT INTO mahasiswa(kd_mahasiswa, nm_mahasiswa, NIM, jurusan, alamat) VALUES('$kd_mahasiswa','$nm_mahasiswa','$nim','$jurusan','$alamat')");
header("location:index.php");
?>