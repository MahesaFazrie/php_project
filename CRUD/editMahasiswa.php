<?php
include 'connect.php';
$nim_lama = $_GET['nim'];
$data = $conn->query("SELECT * FROM mahasiswa WHERE nim='$nim_lama'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Edit Mahasiswa</h2>
    <form method="POST" action="">
        <input type="hidden" name="nim_lama" value="<?= $data['nim']; ?>">
        <input type="text" name="nim_baru" value="<?= $data['nim']; ?>" required>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
        <input type="number" name="umur" value="<?= $data['umur']; ?>" required>
        <button type="submit" name="update">Update</button>
        <a href="DisplayDataMahasiswa.php">Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nim_lama = $_POST['nim_lama'];
        $nim_baru = $_POST['nim_baru'];
        $nama     = $_POST['nama'];
        $umur     = $_POST['umur'];

        if ($nim_baru !== $nim_lama) {
            $cek = $conn->query("SELECT nim FROM mahasiswa WHERE nim='$nim_baru'");
            if ($cek->num_rows > 0) {
                echo "<p style='color:red;'>NIM baru sudah digunakan.</p>";
                exit;
            }
        }

        $sql = "UPDATE mahasiswa SET nim='$nim_baru', nama='$nama', umur='$umur' WHERE nim='$nim_lama'";
        if ($conn->query($sql)) {
            echo "<p>Data berhasil diupdate.</p>";
        } else {
            echo "<p>Error: " . $conn->error . "</p>";
        }
    }
    ?>

</body>
</html>