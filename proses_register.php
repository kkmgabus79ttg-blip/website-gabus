<?php
$conn = new mysqli("localhost", "root", "", "file_manager");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek apakah user sudah ada
$check = $conn->prepare("SELECT * FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Username sudah digunakan. <a href='register_user.php'>Kembali</a>";
} else {
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        echo "Pendaftaran berhasil. <a href='login_user.php'>Login di sini</a>";
    } else {
        echo "Gagal daftar pengguna.";
    }
}
$conn->close();
?>
