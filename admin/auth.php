<?php //melindungi halaman admin supaya tidak bisa dibuka tanpa login
if (session_status() === PHP_SESSION_NONE){
    session_start();
}

if (empty($_SESSION["admin_id"])){
    header("Location: login.php");
    exit;
}