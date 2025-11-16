<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='index.php';</script>";
    exit;
}

$id = (int)$_GET['id'];

$dataQuery = mysqli_query($conn, "SELECT * FROM db_siswa WHERE id=$id");
if (!$dataQuery || mysqli_num_rows($dataQuery) == 0) {
    echo "<script>alert('Data tidak ditemukan'); window.location='index.php';</script>";
    exit;
}

$row = mysqli_fetch_assoc($dataQuery);

if (isset($_POST['update'])) {
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $nik           = mysqli_real_escape_string($conn, $_POST['nik']);
    $nisn          = mysqli_real_escape_string($conn, $_POST['nisn']);
    $tempat_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tahun_lulus   = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);
    $jurusan       = mysqli_real_escape_string($conn, $_POST['jurusan']);

    $sql = "UPDATE db_siswa SET
                nama='$nama',
                nik='$nik',
                nisn='$nisn',
                tempat_lahir='$tempat_lahir',
                tanggal_lahir='$tanggal_lahir',
                alamat='$alamat',
                tahun_lulus='$tahun_lulus',
                jurusan='$jurusan'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Terjadi kesalahan: ".mysqli_error($conn)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>EDIT DATA SISWA</h2>
    <a class="btn" href="index.php">Kembali</a>

    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>

        <label>NIK</label>
        <input type="text" name="nik" value="<?= htmlspecialchars($row['nik']); ?>" required>

        <label>NISN</label>
        <input type="text" name="nisn" value="<?= htmlspecialchars($row['nisn']); ?>" required>

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" value="<?= htmlspecialchars($row['tempat_lahir']); ?>" required>

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($row['tanggal_lahir']); ?>" required>

        <label>Alamat</label>
        <textarea name="alamat" required><?= htmlspecialchars($row['alamat']); ?></textarea>

        <label>Tahun Lulus</label>
        <input type="text" name="tahun_lulus" value="<?= htmlspecialchars($row['tahun_lulus']); ?>" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($row['jurusan']); ?>" required>

        <button type="submit" name="update">Update Data</button>
    </form>
</div>

</body>
</html>