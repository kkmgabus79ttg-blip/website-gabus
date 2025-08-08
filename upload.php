<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login_user.php");
    exit();
}

include 'koneksi.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_FILES["file"]["name"] != "") {
        $filename = $_FILES["file"]["name"];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $target_dir = "uploads/";

        // ✅ Tambahkan di sini:
        $unique_name = time() . '_' . basename($filename);
        $target_file = $target_dir . $unique_name;

        // Validasi tipe file (opsional)
        $allowed = ['jpg', 'png', 'pdf', 'docx'];
        if (!in_array(strtolower($filetype), $allowed)) {
            $message = "Tipe file tidak diperbolehkan.";
        } else {
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
                $description = mysqli_real_escape_string($conn, $_POST["description"]);
                
                // Simpan ke DB pakai nama unik
                $sql = "INSERT INTO files (filename, filepath, filetype, description)
                        VALUES ('$unique_name', '$target_file', '$filetype', '$description')";
                
                mysqli_query($conn, $sql);
                $message = "✅ File berhasil diupload.";
            } else {
                $message = "❌ Upload gagal.";
            }
        }
    } else {
        $message = "❗ Tidak ada file yang dipilih.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload File - Gabus Data Center</title>
</head>
<body>
    <h2>Upload File ke Server</h2>
    <?php if ($message != "") echo "<p><strong>$message</strong></p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <label for="file">Pilih file:</label><br>
        <input type="file" name="file" required><br><br>

        <label for="description">Deskripsi:</label><br>
        <input type="text" name="description" required><br><br>

        <input type="submit" value="Upload">
    </form>
</body>
</html>
