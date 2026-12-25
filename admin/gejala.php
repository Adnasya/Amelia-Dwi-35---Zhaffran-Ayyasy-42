<?php

require_once "header.php";

$pesan = "";
$jenis_pesan = "";

//Tambah dan edit
if (isset($_POST["simpan"])){
    $id = (int)($_POST["id"] ?? 0);
    $kode = trim($_POST["kode_gejala"] ?? "");
    $nama = trim($_POST["nama_gejala"] ?? "");

    try {
        if ($kode === "" || $nama === ""){
            throw new Exception("Gagal menyimpan! Kode dan nama gejala wajib diisi.");
        }

        $cekKode = $koneksi->prepare("SELECT id, nama_gejala FROM gejala WHERE LOWER(kode_gejala) = LOWER(?) AND id != ?");
        $cekKode->execute([$kode, $id]); 
        if ($dup = $cekKode->fetch(PDO::FETCH_ASSOC)){
            throw new Exception("Data GAGAL disimpan! Kode gejala '$kode' sudah terdaftar {$udp['nama_gejala']}.");
        }

        $cekNama = $koneksi->prepare("SELECT id, kode_gejala FROM gejala WHERE LOWER(nama_gejala) = LOWER(?) AND id != ?");
        $cekNama->execute([$nama, $id]);
        if ($udp = $cekNama->fetch(PDO::FETCH_ASSOC)) {
            throw new Exception("Data GAGAL disimpan! Nama gejala '$nama' sudah terdaftar dengan kode {$dup['kode_gejala']}.");
        }

        if ($id > 0){
            $stmt = $koneksi->prepare("UPDATE gejala SET kode_gejala = ?, nama_gejala = ? WHERE id = ?");
            $stmt->execute([$kode, $nama, $id]);
            $pesan = "Berhasil! Data gejala ($kode) diperbarui.";
        }else{
            $stmt = $koneksi->prepare("INSERT INTO gejala (kode_gejala, nama_gejala) VALUES (?, ?)");
            $stmt->execute([$kode, $nama]);
            $pesan = "Berhasil! Gejala baru ($kode - $nama) diambahkan.";
        }
        $jenis_pesan = "success";
    } catch (Exception $e) {
        $pesan = $e->getMessage();
        $jenis_pesan = "error";
    } catch (PDOException $e) {
        $pesan = "Data GAGAL disimpan! Kode atau gejala sudah ada di database.";
        $jenis_pesan = "error";
    }
}

//Hapus
if (isset($_GET["hapus"])) {
    try {
        $stmt = $koneksi->prepare(
            "DELETE FROM gejala WHERE id = ?"
        );

        $stmt->execute([(int)$_GET["hapus"]]);
        $pesan = "Gejala berhasil dihapus.";
    } catch (PDOException $e){
        $pesan = "Gejala tidak bisa dihapus karena masih digunakan dalam aturan atau riwayat konsultasi.";
    }
}

//edit 
$edit = null;

if (isset($_GET["edit"])) {
    $stmt = $koneksi->prepare(
        "SELECT * FROM gejala WHERE id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $edit = $stmt->fetch();
}

//Data Gejala
$data = $koneksi->query(
    "SELECT * FROM gejala ORDER BY kode_gejala"
)->fetchAll();

?>

<div class="page-heading">
    <span class="eyebrow">Pengelolaan Data</span>
    <h1>Data Gejala</h1>
    <p>Kelola gejala penyakit yang dialami kambing.</p>
</div>

<?php if ($pesan !== ""): ?>
    <div class="notice <?= htmlspecialchars($jenis_pesan) ?>"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<!--Form tambah dan edit (Pop Up Modal)-->
<div class="modal-overlay <?=(!empty($edit) || $jenis_pesan === 'error') ? 'show' : ''?>" id="modalGejala">
    <div class="modal-box">
        <div class="modal-eader">
            <h2><?= !empty($edit) ? "Edit Gejala" : "Tambah Gejala" ?></h2>
            <button type="button" class="modal-close" onclick="tutupModalGejala()">&times;</button>
        </div>

        <form method="POST">
            <input type="hidden" name="id"
                value="<?= htmlspecialchars($edit["id"] ?? "") ?>">

            <label>Kode Gejala</label>
            <input type="text" name="kode_gejala" placeholder="Contoh: G070" value="<?= htmlspecialchars($edit["kode_gejala"] ?? "") ?>" required>

            <label>Nama Gejala</label>
            <input type="text" name="nama_gejala" placeholder="Masukkan nama gejala" value="<?= htmlspecialchars($edit["nama_gejala"] ?? "") ?>" required>

            <button type="submit" name="simpan" class="btn">Siman Data</button>
            <button type="button" class="btn-outline" onclick="tutupModalGejala()">Batal</button>
        </form>
    </div>
</div>

<button type="button" class="btn" onclick="bukaModalGejala()">+ Tambah Gejala</button>
<h2>Daftar Gejala</h2>

<div class="table-wrap">
    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Gejala</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $g): ?>

        <tr>
            <td><?= htmlspecialchars($g["kode_gejala"]) ?></td>
            <td><?= htmlspecialchars($g["nama_gejala"]) ?></td>
            <td>
                <a href="gejala.php?edit=<?= (int)$g["id"] ?>">Edit</a>

                |

                <a href="gejala.php?hapus=<?= (int)$g["id"] ?>"
                    onclick="return confirm('Yakin ingin menghapus gejala?')">Hapus</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>
</div>

<script>
    function bukaModalGejala() {
        document.getElementById("modalGejala").classList.add("show");
    }
    function tutupModalGejala() {
        document.getElementById("modalGejala").classList.remove("show");
    }
</script>

<?php require_once "footer.php"; ?>