<?php
require_once "config/koneksi.php";

$sql = "SELECT
            k.id,
            k.nama_pengguna,
            k.tanggal,
            p.nama_penyakit,
            h.persentase
        FROM konsultasi k
        LEFT JOIN hasil_diagnosis h
            ON h.id = (
                SELECT h2.id
                FROM hasil_diagnosis h2
                WHERE h2.konsultasi_id = k.id
                ORDER BY h2.persentase DESC, h2.id ASC LIMIT 1
                )
            LEFT JOIN penyakit p ON p.id = h.penyakit_id
            ORDER BY k.id DESC";
$riwayat = $koneksi->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Riwayat Konsultasi</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <header class="topbar">
            <div class="navwrap">
                <a class="brand" href="index.php">Adnasya Farm</a>
                <nav>
                    <a href="index.php">Beranda</a>
                    <a href="konsultasi.php">Konsultasi</a>
                    <a href="riwayat.php">Riwayat</a>
                </nav>
            </div>
        </header>
        <main class="container">
            <div class="page-heading">
                <span class="eyebrow">Data Konsultasi</span>
                <h1>Riwayat Konsultasi</h1>
                <p>Daftar konsultasi yang pernah dilakukan pengguna.</p>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Tanggal</th>
                            <th>Diangnosis Tertinggi</th>
                            <th>Nilai CF</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($riwayat) > 0): ?>
                        <?php foreach ($riwayat as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($r["nama_pengguna"])?>
                            </td>
                            <td>
                                <?= htmlspecialchars($r["tanggal"])?>
                            </td>
                            <td>
                                <?= htmlspecialchars($r["nama_penyakit"] ?? "-")?>
                            </td>
                            <td>
                                <?= number_format((float)($r["persentase"] ?? 0), 2, ',', ',') ?>%
                            </td>
                            <td>
                                <a href="detail_riwayat.php?id=<?= (int)$r["id"] ?>">Lihat Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Belum ada riwayat konsultasi.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </body>
</html>