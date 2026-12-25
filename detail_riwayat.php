<?php
require_once "config/koneksi.php";

$id = (int)($_GET["id"] ?? 0);

//mengambil data konsultasi
$query = $koneksi->prepare(
    "SELECT * FROM konsultasi WHERE id = ?"
);

$query->execute([$id]);

$konsultasi = $query->fetch();

if (!$konsultasi) {
    die("Data konsultasi tidak ditemukan.");
}

//Mengambil gejala yang dipilih
$query = $koneksi->prepare(
    "SELECT
        g.kode_gejala,
        g.nama_gejala,
        d.cf_pengguna
    FROM detail_konsultasi d
    JOIN gejala g ON g.id = d.gejala_id
    WHERE d.konsultasi_id = ?
    ORDER BY g.kode_gejala"
);

$query->execute([$id]);

$gejala = $query->fetchAll();

//mengambil seluruh hasil diagnosis
$query = $koneksi->prepare(
    "SELECT
        p.kode_penyakit,
        p.nama_penyakit,
        h.nilai_cf,
        h.persentase
    FROM hasil_diagnosis h
    JOIN penyakit p ON p.id = h.penyakit_id
    WHERE h.konsultasi_id = ?
    ORDER BY h.persentase DESC"
);

$query->execute([$id]);

$hasil = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Detail Riwayat</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <header class="topbar">
            <div class="navwrap">
                <a class="brand" href="index.php">Adnasya Farm</a>
                <nav>
                    <a href="riwayat.php">Kembali ke Riwayat</a>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="page-heading">
                <span class="eyebrow">Detail Data</span>
                <h1>Detail Riwayat Konsultasi</h1>
            </div>

            <div class="panel">
                <h2>Informasi Konsultasi</h2>
                <p>
                    Nama Pengguna:
                    <strong>
                        <?= htmlspecialchars($konsultasi["nama_pengguna"]) ?>
                    </strong>
                </p>
                <p>
                    Tanggal Konsultasi:
                    <?= htmlspecialchars($konsultasi["tanggal"]) ?>
                </p>
            </div>

            <h2>Gejala yang Dipilih</h2>

            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Kode Gejala</th>
                        <th>Nama Gejala</th>
                        <th>CF Pengguna</th>
                    </tr>
                    <?php foreach ($gejala as $g): ?>

                    <tr>
                        <td><?= htmlspecialchars($g["kode_gejala"]) ?></td>
                        <td><?= htmlspecialchars($g["nama_gejala"]) ?></td>
                        <td><?= number_format((float)$g["cf_pengguna"], 2) ?>
                    </tr>

                    <?php endforeach; ?>
                </table>
            </div>
            
            <h2>Hasil Perhitungan Certainty Factor</h2>

            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Kode Penyakit</th>
                        <th>Nama Penyakit</th>
                        <th>Nilai CF</th>
                        <th>Persentase</th>
                    </tr>

                    <?php foreach ($hasil as $h): ?>
                    
                    <tr>
                        <td><?= htmlspecialchars($h["kode_penyakit"]) ?></td>
                        <td><?= htmlspecialchars($h["nama_penyakit"]) ?></td>
                        <td><?= number_format((float)$h["nilai_cf"], 4) ?></td>
                        <td><?= number_format((float)$h["persentase"], 2) ?></td>
                    </tr>

                    <?php endforeach; ?>
                </table>
            </div>
        </main>
    </body>
</html>