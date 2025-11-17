<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>TAMBAH DATA</h2>

    <form method="POST">
        <input type="text" name="Nama_alumni" placeholder="Nama Alumni" required>
        <input type="number" name="Tahun_lulus" placeholder="Tahun Lulus (YYYY)" required>

        <select name="Jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>

        <input type="text" name="Pekerjaan_Saat_Ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="text" name="Nomor_Telepon" placeholder="Nomor Telepon" required>
        <input type="email" name="Email" placeholder="Email" required>

        <textarea name="Alamat" placeholder="Alamat Lengkap" required></textarea>

        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $Nama_alumni = $_POST['Nama_alumni'];
        $Tahun_lulus = $_POST['Tahun_lulus'];
        $Jurusan = $_POST['Jurusan'];
        $Pekerjaan_Saat_Ini = $_POST['Pekerjaan_Saat_Ini'];
        $Nomor_Telepon = $_POST['Nomor_Telepon'];
        $Email = $_POST['Email'];
        $Alamat = $_POST['Alamat'];

        // 🔍 Cek apakah email sudah ada
        $cek_email = mysqli_query($conn, "SELECT * FROM alumni WHERE Email='$Email'");
        if (mysqli_num_rows($cek_email) > 0) {
            echo "<p style='color:red;'>Email sudah digunakan, silakan gunakan email lain.</p>";
        } else {
            // INSERT data jika email belum ada
            $sql = "INSERT INTO alumni 
                    (Nama_alumni, Tahun_lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat)
                    VALUES
                    ('$Nama_alumni', '$Tahun_lulus', '$Jurusan', '$Pekerjaan_Saat_Ini', '$Nomor_Telepon', '$Email', '$Alamat')";

            if (mysqli_query($conn, $sql)) {
                echo "<p style='color:green;'>✅ Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
            } else {
                echo "<p style='color:red;'>Gagal menyimpan data: " . mysqli_error($conn) . "</p>";
            }
        }
    }
    ?>
</body>
</html>
