<?php
$koneksi = mysqli_connect("localhost", "root", "mysql", "duata");
echo "Koneksi Berhasil guys";
if (mysqli_connect_error()){
    echo"Koneksi database gagal: " . mysqli_connect_error();
}
?>