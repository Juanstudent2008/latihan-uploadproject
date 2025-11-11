<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="tambah.css">
</head>
<body>
    <h2>Form Mahasiswa</h2>
    <h3>Tambah Mahasiswa</h3>
    <form method="post" action="tambah_aksi.php">
        <table>
            <tr>
                <td>kode Mahasiswa</td>
                <td><input type="text" name="kd_mahasiswa"></td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td><input type="text" name="nm_mahasiswa"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="NIM"></td>
            </tr>
            <tr>
                <td>jurusan</td>
                <td><input type="text" name="jurusan"></td>
            </tr>
            <tr>
                <td>alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SIMPAN"></td>
            </tr>
        </table>
    </form>    
</body>
</html>