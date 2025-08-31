<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Daftar Mahasiswa</h2>

    <form method="GET" action="">
        <input type="text" name="keyword" placeholder="Cari NIM atau Nama" required>
        <button type="submit">Cari</button>
        <a href="DisplayDataMahasiswa.php">Reset</a>
    </form>

    <a href="addMahasiswa.php">+ Tambah Mahasiswa</a>

    <?php
    $keyword = isset($_GET['keyword']) ? $conn->real_escape_string($_GET['keyword']) : "";
    $sql = $keyword ?
        "SELECT * FROM mahasiswa WHERE nim LIKE '%$keyword%' OR nama LIKE '%$keyword%' ORDER BY nim ASC" :
        "SELECT * FROM mahasiswa ORDER BY nim ASC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0):
    ?>
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['nim']; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['umur']; ?></td>
                    <td class="actions">
                        <a href="editMahasiswa.php?nim=<?= $row['nim']; ?>">Edit</a>
                        <a href="deleteMahasiswa.php?nim=<?= $row['nim']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>

</body>
</html>