<?php
require_once "config/koneksi.php";
require_once "includes/gambar_penyakit.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $koneksi->prepare(
    "SELECT k.nama_pengguna, k.tanggal,
            p.kode_penyakit, p.nama_penyakit,
            p.deskripsi, p.solusi,
            h.nilai_cf, h.persentase
     FROM hasil_diagnosis h
     JOIN konsultasi k ON h.konsultasi_id = k.id
     JOIN penyakit p ON h.penyakit_id = p.id
     WHERE h.konsultasi_id = ?
     ORDER BY h.persentase DESC"
);

$stmt->execute([$id]);
$hasil = $stmt->fetchAll();

if (!$hasil) {
    die("Hasil diagnosis tidak ditemukan.");
}

$tertinggi = $hasil[0];
$gambarKasus = getGambarPenyakit($tertinggi["kode_penyakit"]);
$gambarFallback = getGambarUtamaKambing()["fallback"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<div class="container">
    <h1>Hasil Diagnosis</h1>

    <p>Nama pengguna:
        <strong><?= htmlspecialchars($tertinggi["nama_pengguna"]) ?></strong>
    </p>

    <p>Tanggal konsultasi:
        <?= htmlspecialchars($tertinggi["tanggal"]) ?>
    </p>

    <hr>

    <section class="result-hero">
    <div>
        <span class="eyebrow">Kemungkinan Tertinggi</span>
        <h2 style="color:#2b4636; margin:6px 0;">
            <?= htmlspecialchars($tertinggi["nama_penyakit"]) ?>
            <span class="kode-badge"><?= htmlspecialchars($tertinggi["kode_penyakit"]) ?></span>
        </h2>
        <div class="result-score"><?= number_format((float)$tertinggi["persentase"], 2) ?>%</div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?= min(100, max(0, (float)$tertinggi["persentase"])) ?>%;"></div>
        </div>
        <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($tertinggi["deskripsi"] ?? "-")) ?></p>
        <p style="margin-top:12px;"><strong>Solusi:</strong><br><?= nl2br(htmlspecialchars($tertinggi["solusi"] ?? "-")) ?></p>
    </div>

    <div class="result-photo">
        <img src="<?= htmlspecialchars($gambarKasus) ?>"
             onerror="this.onerror=null;this.src='<?= htmlspecialchars($gambarFallback) ?>';"
             alt="Contoh kasus <?= htmlspecialchars($tertinggi["nama_penyakit"]) ?>">
        <span class="photo-caption">Contoh kasus: <?= htmlspecialchars($tertinggi["nama_penyakit"]) ?></span>
    </div>
</section>

    <h3>Perbandingan seluruh penyakit</h3>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Penyakit</th>
            <th>Nilai CF</th>
            <th>Persentase</th>
        </tr>

        <?php foreach ($hasil as $h): ?>
        <tr>
            <td><?= htmlspecialchars($h["kode_penyakit"]) ?></td>
            <td><?= htmlspecialchars($h["nama_penyakit"]) ?></td>
            <td><?= number_format((float)$h["nilai_cf"], 4) ?></td>
            <td><?= number_format((float)$h["persentase"], 2) ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p class="catatan">
        Hasil ini merupakan perkiraan berdasarkan gejala dan bobot
        yang tersimpan dalam sistem, bukan pengganti pemeriksaan dokter hewan.
    </p>

    <a href="konsultasi.php" class="btn">Konsultasi Lagi</a>
    <a href="index.php" class="btn-outline" style="margin-left:8px;">Halaman Utama</a>
</div>

</body>
</html>