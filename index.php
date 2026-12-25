<?php
require_once "includes/gambar_penyakit.php";
$gambar = getGambarUtamaKambing();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosis Penyakit Kambing</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>

<body>

    <!-- Navigasi Website -->
    <header class="topbar">
        <div class="navwrap">

            <a href="index.php" class="brand">
                Adnasya Farm
            </a>

            <nav>
                <a href="index.php">Beranda</a>
                <a href="konsultasi.php">Konsultasi</a>
                <a href="riwayat.php">Riwayat Konsultasi</a>
                <a href="admin/login.php">Login Admin</a>
            </nav>

        </div>
    </header>

    <!-- Konten Utama -->
    <main class="container">
        <section class="hero-goat">
            <div>
                <span class="eyebrow">Sistem Pakar Peternakan Kambing</span>
                <h1 style="font: size 32px; color:#2b4636; margin: 10px 0 14px;">Identifikasi &amp; Diagnosis Penyakit pada Kambing</h1>
                <p style="color:#55658; margin-botton:22px;">
                    Selamat datang di<strong> Adnasya Farm</strong>. Sistem ini membantu mengenali kemungkinan
                    <strong>14 jenis penyakit kambing </strong>berdasarkan gejala yang terlihat menggunakan metode
                    <strong>Certainty Factor</strong>
                </p>
                <a href="konsultasi.php" class="btn">Mulai Konsultasi</a>
                <a href="riwayat.php" class="btn-outline" style="margin-left:8px;">Lihat Riwayat</a>
            </div>
            <div class="hero-image-wrap">
                <img src="<?= htmlspecialchars($gambar['hero']) ?>" alt="Kambing sehat di peternakan">
            </div>
        </section>

        <section class="info-grid">
            <div class="info-card">
                <div class="info-number">14</div>
                <h3>Jenis Penyakit</h3>
                <p>Brucellosis, Mastitis, Antraks, Pneumonia, Orf, Pink Eye, Scabies, Kutu, Kembung, dll.</p>
            </div>
            <div class="info-card">
                <div class="info-number">68</div>
                <h3>Gejala Terdata</h3>
                <p>Berdasarkan pengetahuan 3 dokter hewan dari jurnal JTIKA Vol. 3 No. 1.</p>
            </div>
            <div class="info-card">
                <div class="info-number">CF</div>
                <h3>Certainty Factor</h3>
                <p>Menghitung persentase tingkat keyakinan diagnosis berdasarkan bobot pakar dan user.</p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">

        <div class="footer-content">

            <div class="footer-info">
                <h3>Adnasya Farm</h3>

                <p>
                    Sistem Pakar Diagnosis Penyakit pada Kambing
                    Menggunakan Metode Certainty Factor.
                </p>
            </div>

            <div class="footer-menu">
                <h4>Menu Website</h4>

                <a href="index.php">Beranda</a>
                <a href="konsultasi.php">Konsultasi</a>
                <a href="riwayat.php">Riwayat Konsultasi</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?= date("Y") ?> Adasya Farm.
                Seluruh hak cipta dilindungi.
            </p>
        </div>

    </footer>

</body>
</html>