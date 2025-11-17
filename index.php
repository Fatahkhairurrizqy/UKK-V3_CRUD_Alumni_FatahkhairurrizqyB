<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Daftar Alumni</h2>
    <a href="tambah.php">Tambah Data Alumni</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Alumni</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM alumni ORDER BY Id_Alumni DESC");
        while ($data = mysqli_fetch_assoc($query)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $data['Nama_alumni'] . "</td>";
            echo "<td>" . $data['Tahun_lulus'] . "</td>";
            echo "<td>" . $data['Jurusan'] . "</td>";
            echo "<td>" . $data['Pekerjaan_Saat_Ini'] . "</td>";
            echo "<td>" . $data['Nomor_Telepon'] . "</td>";
            echo "<td>" . $data['Email'] . "</td>";
            echo "<td>" . $data['Alamat'] . "</td>";
            echo "<td>
                    <a href='edit.php?id=" . $data['Id_Alumni'] . "'>Edit</a> |
                    <a href='hapus.php?id=" . $data['Id_Alumni'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
