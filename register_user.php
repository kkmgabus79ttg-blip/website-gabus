<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Pengguna</title>
    <style>
        body { font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f8f9fa; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 350px; }
        input, button { width: 100%; padding: 10px; margin-top: 10px; }
        button { background: green; color: white; border: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Pengguna Baru</h2>
        <form method="POST" action="proses_register.php">
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit">Daftar</button>
        </form>
        <p style="text-align:center; margin-top:10px;">
            Sudah punya akun? <a href="login_user.php">Login</a>
        </p>
    </div>
</body>
</html>
