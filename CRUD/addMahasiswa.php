<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Tambah Mahasiswa</h2>
    <form method="POST" action="">
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="number" name="umur" placeholder="Umur" required>
        <button type="submit" name="simpan">Simpan</button>
        <a href="DisplayDataMahasiswa.php">Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nim  = $_POST['nim'];
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];

        $sql = "INSERT INTO mahasiswa (nim, nama, umur) VALUES ('$nim', '$nama', '$umur')";
        if ($conn->query($sql)) {
            echo "<p>Data berhasil ditambahkan.</p>";
        } else {
            echo "<p>Error: " . $conn->error . "</p>";
        }
    }
    ?>

</body>
</html>