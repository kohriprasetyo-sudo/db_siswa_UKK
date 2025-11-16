<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>TAMBAH DATA SISWA</h2>

    <a class="btn" href="index.php">Kembali</a>

    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama">

        <label>NIK</label>
        <input type="text" name="nik">

        <label>NISN</label>
        <input type="text" name="nisn">

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <label>Alamat</label>
        <textarea name="alamat"></textarea>

        <label>Tahun Lulus</label>
        <input type="text" name="tahun_lulus">

        <label>Jurusan</label>
        <input type="text" name="jurusan">

        <button type="submit" name="simpan">Simpan Data</button>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $sql = "INSERT INTO db_siswa (nama, nik, nisn, tempat_lahir, tanggal_lahir, alamat, tahun_lulus, jurusan)
                VALUES (
                    '$_POST[nama]',
                    '$_POST[nik]',
                    '$_POST[nisn]',
                    '$_POST[tempat_lahir]',
                    '$_POST[tanggal_lahir]',
                    '$_POST[alamat]',
                    '$_POST[tahun_lulus]',
                    '$_POST[jurusan]'
                )";

        mysqli_query($conn, $sql);

        echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
    }
    ?>

</div>

</body>
</html>