<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP MAHASISWA</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<a href="tambah.php">+ TAMBAH MAHASISWA</a>
<br/><br/>

<table border="1">
    <tr>
        <th>NO</th>
        <th>Kode Mahasiswa</th>
        <th>Nama Mahasiswa</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Alamat</th>
        <th>OPSI</th>
    </tr>

    <?php
    include 'koneksi.php';  // Connect to database

    $no = 1;  // Initialize row number
    $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");  // Query all students
    while ($d = mysqli_fetch_array($data)) {
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['kd_mahasiswa']; ?></td>
            <td><?php echo $d['nm_mahasiswa']; ?></td>
            <td><?php echo $d['NIM']; ?></td>
            <td><?php echo $d['jurusan']; ?></td>
            <td><?php echo $d['alamat']; ?></td>
            <td>
                <a href="update.php?kd=<?php echo $d['kd_mahasiswa']; ?>">UPDATE</a>
                <a href="delete.php?kd=<?php echo $d['kd_mahasiswa']; ?>">DELETE</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>
</body>
</html>