<?php
require_once "header.php";

$pesan = "";

//Simpan aturan
if (isset($_POST["simpan"])){
    $id = (int)($_POST["id"] ?? 0);
    $penyakit_id = (int)$_POST["penyakit_id"];
    $gejala_id = (int)$_POST["gejala_id"];
    $cf = (float)$_POST["cf_pakar"];

    if ($cf < 0 || $cf > 1){
        $pesan = "Nilai CF harus antara 0 sampai 1.";
    } else {
        try {
            if ($id > 0){
                $stmt = $koneksi->prepare(
                    "UPDATE aturan
                    SET penyakit_id = ?,
                        gejala_id = ?,
                        cf_pakar = ?
                    WHERE id = ?"
                );

                $stmt->execute([$penyakit_id, $gejala_id, $cf, $id]);

                $pesan = "Aturan berhasil diperbarui.";
            } else {
                $stmt = $koneksi->prepare(
                    "INSERT INTO aturan
                    (penyakit_id, gejala_id, cf_pakar)
                    VALUES (?, ?, ?)"
                );

                $stmt->execute([$penyakit_id, $gejala_id, $cf]);
                $pesan = "Aturan berhasil ditambahkan.";
            }
        } catch (PDOException $e){
            $pesan = "Gagal menyimpan. Periksa apakah aturan penyakit dan gejala tersebut sudah tersedia.";
        }
    }
}

//Hapus aturan
if (isset($_GET["hapus"])){
    $stmt = $koneksi->prepare(
        "DELETE FROM aturan WHERE id = ?"
    );

    $stmt->execute([(int)$_GET["hapus"]]);

    $pesan = "Aturan berhasil dihapus.";
}

//Data edit
$edit = null;

if (isset($_GET["edit"])){
    $stmt = $koneksi->prepare(
        "SELECT * FROM aturan WHERE id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $edit = $stmt->fetch();
}

//Data penyakit
$penyakit = $koneksi->query(
    "SELECT * FROM penyakit ORDER BY CAST(SUBSTRING(kode_penyakit, 2) AS UNSIGNED) ASC"
)->fetchAll();

//Data gejala
$gejala = $koneksi->query(
    "SELECT * FROM gejala ORDER BY kode_gejala"
)->fetchAll();

//daftar aturan
$data = $koneksi->query(
    "SELECT
        a.id,
        a.cf_pakar,
        p.kode_penyakit,
        p.nama_penyakit,
        g.kode_gejala,
        g.nama_gejala
    FROM aturan a
    JOIN penyakit p ON p.id = a.penyakit_id
    JOIN gejala g ON g.id = a.gejala_id
    ORDER BY CAST(SUBSTRING(p.kode_penyakit,2) AS UNSIGNED) ASC, g.kode_gejala ASC"
)->fetchAll();

?>
<div class="page-heading">
    <span class="eyebrow">Penglolaan Pengetahuan</span>

    <h1>Aturan Certainty Factor</h1>

    <p>Aturan hubungan penyakit, gejala, dan nilai CF pakar.</p>
</div>

<?php if ($pesan): ?>
    <p class="notice"><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<div class="modal-overlay <?= !empty($edit) ? 'show' : '' ?>" id="modalAturan">
    <div class="modal-box">
        <div class="modal-header">
            <h2><?= !empty($edit) ? "Edit Aturan" : "Tambah Aturan" ?></h2>
            <button type="button" class="modal-close" onclick="tutupModalAturan()">&times;</button>
        </div>

    <form method="POST">
        <input type="hidden" name="id"
            value="<?= htmlspecialchars($edit["id"] ?? "")?>">

        <label>Penyakit</label>

        <select name="penyakit_id" required>
            <option value="">Pilih Penyakit</option>

            <?php foreach ($penyakit as $p): ?>

            <option value="<?= (int)$p["id"] ?>"
                <?= ($edit && $edit["penyakit_id"] == $p["id"]) ? "selected" : "" ?>>

                <?= htmlspecialchars($p["kode_penyakit"]." - " . $p["nama_penyakit"]) ?>
            </option>

            <?php endforeach; ?>
        </select>

        <label>Gejala</label>
        <select name="gejala_id" required>
            <option value="">Pilih Gejala</option>

            <?php foreach ($gejala as $g): ?>

            <option value="<?= (int)$g["id"] ?>"
                <?= ($edit && $edit["gejala_id"] == $g["id"]) ? "selected" : "" ?>>

                <?= htmlspecialchars($g["kode_gejala"] . " - " . $g["nama_gejala"]) ?>
            </option>

            <?php endforeach; ?>
        </select>

        <label>Nilai CF Pakar</label>

        <input type="number"
            name="cf_pakar"
            min="0"
            max="1"
            step="0.01"
            value="<?= htmlspecialchars((string)($edit["cf_pakar"] ?? ""))?>" required>

        <button type="submit" name="simpan" class="btn">Simpan Aturan</button>

        <button type="button" class="btn-outline" onclick="tutupModalAturan()">Batal</button>
    </from>
    </div>
</div>

<button type="button" class="btn" onclick="bukaModalAturan()" style="margin-bottom:18; display:inlineblock;">+ Tambah Aturan</button>
<h2 style="text-align:left; margin:16px 0 10px; clear:both;">Daftar Aturan</h2>
<div class="table-wrap" style="text-align:left;">

    <table>
        <tr>
            <th>No.</th>
            <th>Penyakit</th>
            <th>Gejala</th>
            <th>CF Pakar</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $i => $a): ?>

        <tr>
            <td><?= $i + 1 ?></td>

            <td><?= htmlspecialchars($a["kode_penyakit"] . " - ". $a["nama_penyakit"]) ?></td>
            <td><?= htmlspecialchars($a["kode_gejala"] . " - " . $a["nama_gejala"]) ?></td>
            <td><?= number_format((float)$a["cf_pakar"], 2) ?></td>
            <td>
                <a href="aturan.php?edit=<?= (int)$a["id"] ?>">Edit</a>
                |
                <a href="aturan.php?hapus=<?= (int)$a["id"] ?>"
                    onclick="return confirm('Yakin ingin menghapus aturan ini?')">Hapus</a>
            </td> 
        </tr>

        <?php endforeach; ?>
    </table>
</div>

<script>
    function bukaModalAturan() {
        document.getElementById("modalAturan").classList.add("show");
    }
    function tutupModalAturan() {
        document.getElementById("modalAturan").classList.remove("show");
    }
</script>

<?php require_once "footer.php"; ?>