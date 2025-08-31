<?php
include 'connect.php';
$nim = $_GET['nim'];

$sql = "DELETE FROM mahasiswa WHERE nim='$nim'";
if ($conn->query($sql)) {
    header("Location: DisplayDataMahasiswa.php");
} else {
    echo "Gagal menghapus data: " . $conn->error;
}
?>