<?php
require_once "config/koneksi.php";
require_once "includes/fungsi_cf.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: konsultasi.php");
    exit;
}

$nama = trim($_POST["nama_pengguna"] ?? "");
$pilihan = $_POST["gejala"] ?? [];
$cfPengguna = $_POST["cf_pengguna"] ?? [];

if ($nama == "" || count($pilihan) == 0) {
    die("Nama dan minimal satu gejala harus diisi. <a href='konsultasi.php'>Kembali</a>");
}

// Menyiapkan data CF pengguna
$gejalaDipilih = [];

foreach ($pilihan as $idGejala => $nilai) {
    $idGejala = (int)$idGejala;
    $cf = (float)($cfPengguna[$idGejala] ?? 0);

    if ($cf > 0 && $cf <= 1) {
        $gejalaDipilih[$idGejala] = $cf;
    }
}

if (count($gejalaDipilih) == 0) {
    die("Pilih tingkat keyakinan untuk gejala yang dipilih. <a href='konsultasi.php'>Kembali</a>");
}

try {
    $koneksi->beginTransaction();

    // Menyimpan data konsultasi
    $simpan = $koneksi->prepare(
        "INSERT INTO konsultasi (nama_pengguna, tanggal)
         VALUES (?, NOW())"
    );
    $simpan->execute([$nama]);

    $idKonsultasi = $koneksi->lastInsertId();

    // Menyimpan gejala dan CF pengguna
    $detail = $koneksi->prepare(
        "INSERT INTO detail_konsultasi
         (konsultasi_id, gejala_id, cf_pengguna)
         VALUES (?, ?, ?)"
    );

    foreach ($gejalaDipilih as $idGejala => $cf) {
        $detail->execute([$idKonsultasi, $idGejala, $cf]);
    }

    // Mengambil seluruh data penyakit
    $penyakit = $koneksi->query(
        "SELECT * FROM penyakit ORDER BY kode_penyakit"
    )->fetchAll();

    // Menghitung CF untuk setiap penyakit
    $simpanHasil = $koneksi->prepare(
        "INSERT INTO hasil_diagnosis
         (konsultasi_id, penyakit_id, nilai_cf, persentase)
         VALUES (?, ?, ?, ?)"
    );

    foreach ($penyakit as $p) {
        $sql = "SELECT a.cf_pakar, d.cf_pengguna
                FROM aturan a
                JOIN detail_konsultasi d
                    ON a.gejala_id = d.gejala_id
                WHERE a.penyakit_id = ?
                AND d.konsultasi_id = ?";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([$p["id"], $idKonsultasi]);
        $aturanCocok = $stmt->fetchAll();

        $nilaiCF = [];

        foreach ($aturanCocok as $aturan) {
            $cfPakar = (float)$aturan["cf_pakar"];
            $cfUser = (float)$aturan["cf_pengguna"];

            $nilaiCF[] = $cfPakar * $cfUser;
        }

        $hasilCF = hitungCF($nilaiCF);
        $persentase = $hasilCF * 100;

        $simpanHasil->execute([
            $idKonsultasi,
            $p["id"],
            $hasilCF,
            $persentase
        ]);
    }

    $koneksi->commit();

    header("Location: hasil.php?id=" . $idKonsultasi);
    exit;

} catch (Exception $e) {
    if ($koneksi->inTransaction()) {
        $koneksi->rollBack();
    }

    die("Terjadi kesalahan: " . htmlspecialchars($e->getMessage()));
}
?>