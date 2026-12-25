<?php
require_once "config/koneksi.php";

$gejala = $koneksi->query("SELECT id, kode_gejala, nama_gejala FROM gejala ORDER BY kode_gejala ASC")
->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Penyakit Kambing</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<div class="container">
    <h1>Form Konsultasi</h1>
    <p>Masukkan nama dan pilih gejala yang dialami kambing.</p>

    <?php if (count($gejala) == 0): ?>
        <p>Data gejala belum tersedia. Periksa kembali database.</p>
    <?php else: ?>

    <form action="proses_diagnosis.php" method="POST">

        <label>Nama pengguna</label>
        <input type="text" name="nama_pengguna" required>

<div class="konsultasi-toolbar">
    <div>
        <h3 style="margin:0;">Pilih gejala yang dialami kambing</h3>
        <small>Terpilih: <strong id="jumlahDipilih">0</strong> gejala</small>
    </div>
    <input type="text" id="cariGejala" class="search-input" placeholder="Cari kode atau nama gejala...">
</div>

<?php foreach ($gejala as $g): ?>
    <div class="gejala-card" data-text="<?= strtolower(htmlspecialchars($g['kode_gejala'] . ' ' . $g['nama_gejala'])) ?>">
        <label class="gejala-check">
            <input type="checkbox"
                   name="gejala[<?= (int)$g['id'] ?>]"
                   value="1"
                   onchange="aturPilihan(this)">
            <span>
                <span class="kode-badge"><?= htmlspecialchars($g['kode_gejala']) ?></span>
                <?= htmlspecialchars($g['nama_gejala']) ?>
            </span>
        </label>

        <div class="gejala-cf">
            <select name="cf_pengguna[<?= (int)$g['id'] ?>]" disabled>
                <option value="0">-- Pilih keyakinan --</option>
                <option value="0.2">Tidak yakin (0.2)</option>
                <option value="0.4">Kurang yakin (0.4)</option>
                <option value="0.6">Cukup yakin (0.6)</option>
                <option value="0.8">Yakin (0.8)</option>
                <option value="1.0">Sangat yakin (1.0)</option>
            </select>
        </div>
    </div>
<?php endforeach; ?>

<button type="submit" class="btn" style="margin-top:16px;">Proses Diagnosis</button>

    </form>
    <?php endif; ?>
</div>

<script>
function aturPilihan(checkbox) {
    const card = checkbox.closest(".gejala-card");
    const pilihan = card.querySelector("select");
    pilihan.disabled = !checkbox.checked;
    if (checkbox.checked) {
        card.classList.add("aktif");
        if (pilihan.value === "0") pilihan.value = "0.6";
    } else {
        card.classList.remove("aktif");
        pilihan.value = "0";
    }
    const total = document.querySelectorAll('.gejala-card input[type="checkbox"]:checked').length;
    document.getElementById("jumlahDipilih").textContent = total;
}

document.getElementById("cariGejala")?.addEventListener("input", function () {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll(".gejala-card").forEach(function (card) {
        card.style.display = (card.getAttribute("data-text") || "").includes(q) ? "" : "none";
    });
});
</script>

</body>
</html>