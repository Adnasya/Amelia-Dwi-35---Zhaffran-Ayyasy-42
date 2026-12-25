<?php

$host = "localhost";
$dbname = "spk_kambing";
$username = "root";
$password = "";

try {

    $koneksi = new PDO(
        "mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8mb4",
        $username,
        $password
    );

    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $koneksi->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Koneksi database gagal: " . $e->getMessage());

}

?>