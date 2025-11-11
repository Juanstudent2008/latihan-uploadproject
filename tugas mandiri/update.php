<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP MAHASISWA</title>
    <link rel="stylesheet" href="update.css">
</head>
<body>
    <h2>CRUD DATA MAHASISWA UNIVERSITAS NEGRI YANTO</h2>
    <a href="index.php">KEMBALI</a>
    <br/><br/>
    <h3>EDIT DATA MAHASISWA</h3>
    <?php
    include 'koneksi.php';
    $kd_mahasiswa = $_GET['kd'];
    $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE kd_mahasiswa='$kd_mahasiswa'");
    while($d = mysqli_fetch_array($data))
    ?>
    <form method="post" action="ubah.php">
        <table>
            <tr>
                <td>Kode Mahasiswa</td>
                <td>
                    <input type="hidden" name="kd_mahasiswa" value="<?php echo $d['kd_mahasiswa']; ?>">
                    <input type="text" name="Kode_Mahasiswa_display" value="<?php echo $d['Kode_Mahasiswa']; ?>" disabled>
                </td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td>
                    <input type="text" name="nm_mahasiswa" value="<?php echo $d['nm_mahasiswa']; ?>">
                </td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>
                    <input type="text" name="NIM" value="<?php echo $d['NIM']; ?>">
                </td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td>
                    <input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>">
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>
                    <input type="text" name="alamat" value="<?php echo $d['alamat']; ?>">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="SIMPAN">
                </td>
            </tr>
        </table>
    </form>
    ?>
</body>
</html>