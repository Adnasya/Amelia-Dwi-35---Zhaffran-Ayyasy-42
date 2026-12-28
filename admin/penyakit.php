<?php

require_once "header.php";

$pesan = "";
$jenis_pesan = "";

// Menyiapkan data form
$formData = [
    "id" => "",
    "kode_penyakit" => "",
    "nama_penyakit" => "",
    "deskripsi" => "",
    "solusi" => ""
];

// Proses tambah dan edit penyakit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan"])) {

    $id = (int)($_POST["id"] ?? 0);
    $kode = trim($_POST["kode_penyakit"] ?? "");
    $nama = trim($_POST["nama_penyakit"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $solusi = trim($_POST["solusi"] ?? "");

    // Menyimpan input agar tidak hilang jika terjadi kesalahan
    $formData = [
        "id" => $id,
        "kode_penyakit" => $kode,
        "nama_penyakit" => $nama,
        "deskripsi" => $deskripsi,
        "solusi" => $solusi
    ];

    try {

        // Memeriksa apakah semua kolom sudah diisi
        if ($kode === "" || $nama === "" ||
            $deskripsi === "" || $solusi === "") {

            throw new Exception("Semua kolom wajib diisi.");

        }

        // Memeriksa kode penyakit yang sama
        $cekKode = $koneksi->prepare(
            "SELECT id FROM penyakit
             WHERE LOWER(kode_penyakit) = LOWER(?) AND id != ?"
        );

        $cekKode->execute([$kode, $id]);

        if ($cekKode->fetch()) {
            throw new Exception(
                "Kode penyakit sudah terdaftar. Gunakan kode lain."
            );
        }

        // Memeriksa nama penyakit yang sama
        $cekNama = $koneksi->prepare(
            "SELECT id FROM penyakit
             WHERE LOWER(nama_penyakit) = LOWER(?) AND id != ?"
        );

        $cekNama->execute([$nama, $id]);

        if ($cekNama->fetch()) {
            throw new Exception(
                "Nama penyakit sudah terdaftar. Gunakan nama lain."
            );
        }

        // Jika ID lebih dari 0 berarti EDIT
        if ($id > 0) {

            $sql = "UPDATE penyakit
                    SET kode_penyakit = ?,
                        nama_penyakit = ?,
                        deskripsi = ?,
                        solusi = ?
                    WHERE id = ?";

            $stmt = $koneksi->prepare($sql);

            $stmt->execute([
                $kode,
                $nama,
                $deskripsi,
                $solusi,
                $id
            ]);

            $pesan = "Data penyakit berhasil diperbarui!";
            $jenis_pesan = "success";
            header("Location: penyait.php");
            exit;
        } else {

            // Jika ID 0 berarti TAMBAH DATA
            $sql = "INSERT INTO penyakit
                    (kode_penyakit, nama_penyakit, deskripsi, solusi)
                    VALUES (?, ?, ?, ?)";

            $stmt = $koneksi->prepare($sql);

            $stmt->execute([
                $kode,
                $nama,
                $deskripsi,
                $solusi
            ]);

            $pesan = "Data penyakit berhasil ditambahkan!";
            $jenis_pesan = "success";
            header("Location: penyakit.php");
            exit;
        }

        // Kosongkan form setelah berhasil
        $formData = [
            "id" => "",
            "kode_penyakit" => "",
            "nama_penyakit" => "",
            "deskripsi" => "",
            "solusi" => ""
        ];

    } catch (Exception $e) {

        $pesan = $e->getMessage();
        $jenis_pesan = "error";

    } catch (PDOException $e) {

        $pesan = "Data gagal disimpan. Periksa kembali database.";
        $jenis_pesan = "error";

    }
}


// Proses hapus penyakit
if (isset($_GET["hapus"])) {

    $id = (int)$_GET["hapus"];

    try {

        $stmt = $koneksi->prepare(
            "DELETE FROM penyakit WHERE id = ?"
        );

        $stmt->execute([$id]);

        $pesan = "Data penyakit berhasil dihapus!";
        $jenis_pesan = "success";

    } catch (PDOException $e) {

        $pesan = "Penyakit tidak bisa dihapus karena masih digunakan oleh aturan atau riwayat.";
        $jenis_pesan = "error";

    }

}


// Proses mengambil data untuk diedit
if (isset($_GET["edit"])) {

    $stmt = $koneksi->prepare(
        "SELECT * FROM penyakit WHERE id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $edit = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($edit) {
        $formData = $edit;
    }

}


// Mengambil seluruh data penyakit
$data = $koneksi->query(
    "SELECT * FROM penyakit ORDER BY CAST(SUBSTRING(kode_penyakit, 2) AS UNSIGNED)"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-heading">

    <span class="eyebrow">Pengelolaan Data</span>

    <h1>Data Penyakit</h1>

    <p>Kelola informasi penyakit pada kambing.</p>

</div>


<!-- Notifikasi -->
<?php if ($pesan !== ""): ?>

    <div class="notice <?= $jenis_pesan ?>">
        <?= htmlspecialchars($pesan) ?>
    </div>

<?php endif; ?>


<!-- Form Tambah dan Edit (Pop-Up Modal) -->
<div class="modal-overlay <?= (!empty($formData['id']) || $jenis_pesan === 'error') ? 'show' : '' ?>" id="modalPenyakit">
    <div class="modal-box">

        <div class="modal-header">
            <h2>
                <?= !empty($formData["id"]) ? "Edit Penyakit" : "Tambah Penyakit" ?>
            </h2>
            <button type="button" class="modal-close" onclick="tutupModal()">&times;</button>
        </div>

        <form method="POST">

            <input type="hidden" name="id"
                value="<?= htmlspecialchars($formData["id"] ?? "") ?>">

            <label>Kode Penyakit</label>
            <input type="text"
                name="kode_penyakit"
                placeholder="Contoh: P15"
                value="<?= htmlspecialchars($formData["kode_penyakit"] ?? "") ?>"
                required>

            <label>Nama Penyakit</label>
            <input type="text"
                name="nama_penyakit"
                placeholder="Masukkan nama penyakit"
                value="<?= htmlspecialchars($formData["nama_penyakit"] ?? "") ?>"
                required>

            <label>Deskripsi</label>
            <textarea name="deskripsi"
                placeholder="Masukkan deskripsi penyakit"
                required><?= htmlspecialchars($formData["deskripsi"] ?? "") ?></textarea>

            <label>Solusi</label>
            <textarea name="solusi"
                placeholder="Masukkan solusi penanganan penyakit"
                required><?= htmlspecialchars($formData["solusi"] ?? "") ?></textarea>

            <button type="submit" name="simpan" class="btn">
                Simpan Data
            </button>

            <button type="button" class="btn-outline" onclick="tutupModal()">
                Batal
            </button>

        </form>

    </div>
</div>


<!-- Daftar Penyakit -->
<button type="button" class="btn" onclick="bukaModal()">+ Tambah Penyakit</button>
<h2>Daftar Penyakit</h2>

<div class="table-wrap">

    <table>

        <tr>
            <th>Kode Penyakit</th>
            <th>Nama Penyakit</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $p): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($p["kode_penyakit"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($p["nama_penyakit"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($p["deskripsi"]) ?>
                </td>

                <td>

                    <a href="penyakit.php?edit=<?= (int)$p["id"] ?>">
                        Edit
                    </a>

                    |

                    <a href="penyakit.php?hapus=<?= (int)$p["id"] ?>"
                        onclick="return confirm('Yakin ingin menghapus penyakit ini?')">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<script>
function bukaModal() {
    document.getElementById("modalPenyakit").classList.add("show");
}
function tutupModal() {
    document.getElementById("modalPenyakit").classList.remove("show");
}
</script>

<?php require_once "footer.php"; ?>