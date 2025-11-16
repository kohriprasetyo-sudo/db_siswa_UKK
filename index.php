<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>DATA SISWA</h2>

    <a class="btn" href="tambah.php">+ Tambah Data</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIK</th>
            <th>NISN</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query  = mysqli_query($conn, "SELECT * FROM db_siswa");

        if ($query && mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= htmlspecialchars($row['Id']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['nisn']) ?></td>
            <td><?= htmlspecialchars($row['tempat_lahir']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
            <td><?= htmlspecialchars($row['jurusan']) ?></td>

            <td>
                <a class="btn-warning btn" href="edit.php?id=<?= $row['Id']; ?>">Edit</a>
                <a class="btn-danger btn" href="hapus.php?id=<?= $row['Id']; ?>" 
                   onclick="return confirm('Yakin ingin hapus?');">Hapus</a>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='10' style='text-align:center;'>Belum ada data</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>