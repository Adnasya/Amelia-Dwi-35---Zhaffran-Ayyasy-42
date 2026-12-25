<?php
//file ini dugunakan untuk membuat akun admin pertama
require_once "../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (strlen($username) < 4 || strlen($password) <8){
        $pesan = "Username minimal 4 karakter dan password minimal 8 karakter.";
    } else {
        $cek = $koneksi->prepare(
            "SELECT id FROM admin WHERE username = ?"
        );

        $cek->execute([$username]);

        if ($cek->fetch()) {
            $pesan = "Username sudah digunakan.";
        } else{
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = $koneksi->prepare(
                "INSERT INTO admin (username, password) VALUES (?, ?)"
            );

            $simpan->execute([$username, $hash]);
            $pesan = "Akun admin berhasil dibuat. Silahkan login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Buat Admin</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>
    <body>
        <main class="container">
            <div class="login-card">
                <h1>Buat Akun Admin</h1>
                <p><?= htmlspecialchars($pesan) ?></p>
                <form method="POST">
                    <label>Username</label>
                    <input type="text" name="username" required>
                    <label>Password</label>
                    <input type="password" name="password" required>
                    <button type="submit" class="btn">Buat Akun</button>
                </form>

                <p><a href="login.php">Kembali ke Login</a></p>
            </div>
        </main>
    </body>
</html>