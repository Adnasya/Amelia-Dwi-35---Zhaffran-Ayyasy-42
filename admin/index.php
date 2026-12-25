<?php

require_once "header.php";

$total_penyakit = $koneksi->query(
    "SELECT COUNT(*) FROM penyakit"
)->fetchColumn();

$total_gejala = $koneksi->query(
    "SELECT COUNT(*) FROM gejala"
)->fetchColumn();

$total_aturan = $koneksi->query(
    "SELECT COUNT(*) FROM aturan"
)->fetchColumn();

$total_konsultasi = $koneksi->query(
    "SELECT COUNT(*) FROM konsultasi"
)->fetchColumn();

?>

<div class="page-heading">
    <span class="eyebrow">Panel Pengelola</span>
    <h1>Dashbord Admin</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION["admin_username"]) ?>.</p>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Data Penyakit</h3>
        <h2><?= $total_penyakit ?></h2>
        <a href="penyakit.php">Kelola Penyakit</a>
    </div>

    <div class="stat-card">
        <h3>Data gejala</h3>
        <h2><?= $total_aturan ?></h2>
        <a href="aturan.php">Kelola Aturan</a>
    </div>

    <div class="stat-card">
        <h3>Konsultasi</h3>
        <h2><?= $total_konsultasi ?></h2>
        <a href="../riwayat.php">Lihat Riwayat</a>
    </div>
</div>

<?php require_once "footer.php"; ?>