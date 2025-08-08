<?php
include 'koneksi.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM files WHERE id=$id");
$data = mysqli_fetch_assoc($result);

// Hapus file dari folder
if(file_exists($data['filepath'])) {
    unlink($data['filepath']);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM files WHERE id=$id");

header("Location: index.php");
?>