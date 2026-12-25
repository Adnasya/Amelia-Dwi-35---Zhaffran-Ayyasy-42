<?php
session_start();

require_once "../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $query = $koneksi->prepare(
        "SELECT * FROM admin WHERE username = ?"
    );

    $query->execute([$username]);

    $admin = $query->fetch();

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: index.php");
        exit;

    } else {

        $pesan = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">

    <div class="login-card">

        <h1>Login Admin</h1>

        <p>Masuk untuk mengelola Adnasya Farm.</p>

        <?php if ($pesan): ?>
            <p class="error"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Username</label>

            <input type="text" name="username" required>

            <label>Password</label>

            <input type="password" name="password" required>

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <p>
            <a href="../index.php">Kembali ke Beranda</a>
        </p>

    </div>

</main>

</body>
</html>