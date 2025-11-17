<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM alumni WHERE Id_Alumni='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $Nama_alumni = $_POST['Nama_alumni'];
    $Tahun_lulus = $_POST['Tahun_lulus'];
    $Jurusan = $_POST['Jurusan'];
    $Pekerjaan_Saat_Ini = $_POST['Pekerjaan_Saat_Ini'];
    $Nomor_Telepon = $_POST['Nomor_Telepon'];
    $Email = $_POST['Email'];
    $Alamat = $_POST['Alamat'];

    $update = mysqli_query($conn, "UPDATE alumni SET 
        Nama_alumni='$Nama_alumni',
        Tahun_lulus='$Tahun_lulus',
        Jurusan='$Jurusan',
        Pekerjaan_Saat_Ini='$Pekerjaan_Saat_Ini',
        Nomor_Telepon='$Nomor_Telepon',
        Email='$Email',
        Alamat='$Alamat'
        WHERE Id_Alumni='$id'");

    if ($update) {
        echo "<p style='color:green;'>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    } else {
        echo "<p style='color:red;'>Gagal update: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Edit Data Alumni</h2>
<form method="POST">
    <input type="text" name="Nama_alumni" value="<?= $row['Nama_alumni']; ?>" required>
    <input type="number" name="Tahun_lulus" value="<?= $row['Tahun_lulus']; ?>" required>
    <select name="Jurusan" required>
        <option value="RPL" <?= $row['Jurusan']=='RPL'?'selected':'' ?>>RPL</option>
        <option value="TKJ" <?= $row['Jurusan']=='TKJ'?'selected':'' ?>>TKJ</option>
        <option value="TJAT" <?= $row['Jurusan']=='TJAT'?'selected':'' ?>>TJAT</option>
        <option value="ANIMASI" <?= $row['Jurusan']=='ANIMASI'?'selected':'' ?>>ANIMASI</option>
    </select>
    <input type="text" name="Pekerjaan_Saat_Ini" value="<?= $row['Pekerjaan_Saat_Ini']; ?>" required>
    <input type="text" name="Nomor_Telepon" value="<?= $row['Nomor_Telepon']; ?>" required>
    <input type="email" name="Email" value="<?= $row['Email']; ?>" required>
    <textarea name="Alamat" required><?= $row['Alamat']; ?></textarea>
    <button type="submit" name="submit">Update</button>
</form>
