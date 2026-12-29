# 🐐 Adnasya Farm — Sistem Pakar Diagnosis Penyakit Kambing

Aplikasi web sistem pakar untuk membantu peternak melakukan diagnosis awal penyakit pada kambing menggunakan metode **Forward Chaining** dan **Certainty Factor (CF)** berbasis PHP & MySQL.

---

## ✨ Fitur Utama

### Pengguna (Peternak)
- **Beranda** informatif tentang sistem pakar dan alur konsultasi.
- **Konsultasi Interaktif** dengan pemilihan gejala dan tingkat keyakinan pengguna (`CF User`).
- **Hasil Diagnosis** lengkap dengan penyakit tertinggi, nilai CF, persentase keyakinan (progress bar), foto kasus proporsional, deskripsi, dan solusi penanganan awal.
- **Riwayat Diagnosis** tersimpan di database untuk dilihat kembali kapan saja.

### Admin
- **Dashboard** ringkasan data penyakit, gejala, dan aturan.
- **CRUD Penyakit, Gejala, dan Aturan** menggunakan pop-up modal modern.
- **Validasi Anti-Duplikat** (case-insensitive) untuk kode dan nama penyakit/gejala.
- **Pengurutan Numerik** otomatis pada kode penyakit (`P1`–`P14` dst.).

---

## 🧠 Metode yang Digunakan

1. **Forward Chaining** — mencocokkan fakta/gejala yang dipilih pengguna (`detail_konsultasi`) dengan tabel `aturan` untuk menemukan kandidat penyakit.
2. **Certainty Factor (CF)** — menghitung tingkat keyakinan dari setiap kandidat penyakit:
   - **CF Gejala:**
     `CF[H,E] = CF Pakar × CF User`
   - **CF Combine** *(jika lebih dari 1 gejala cocok pada penyakit yang sama)*:
     `CF Combine = CF Lama + CF Baru × (1 − CF Lama)`
   - **Persentase:** `CF Combine × 100%`

---

## 📊 Basis Pengetahuan

Berdasarkan jurnal rujukan:
- **14 Penyakit** (`P1` – `P14`)
- **68 Gejala Unik** (`G001` – `G069`)
- **89 Aturan Pakar** (beserta bobot `CF Pakar`)

> **Verifikasi Tabel II Jurnal:** Scabies (`P9`) = **100,00%** (cocok dengan hasil web dan Excel).

---

## 📁 Struktur Folder

```text
spk-kambing/
├── admin/
│   ├── aturan.php          # Kelola aturan & bobot CF pakar
│   ├── buat_admin.php      # Buat akun admin baru
│   ├── gejala.php          # Kelola data gejala
│   ├── index.php           # Dashboard admin
│   ├── login.php           # Login admin
│   └── penyakit.php        # Kelola data penyakit
├── assets/css/style.css    # Styling antarmuka
├── config/koneksi.php      # Koneksi database MySQL (PDO)
├── includes/
│   ├── fungsi_cf.php       # Fungsi perhitungan CF Combine
│   └── gambar_penyakit.php # Pemetaan URL foto kasus penyakit
├── hasil.php               # Halaman hasil diagnosis
├── index.php               # Halaman utama
├── konsultasi.php          # Form konsultasi gejala
├── proses_diagnosis.php    # Forward Chaining & proses hitung CF
├── riwayat.php             # Daftar riwayat konsultasi
└── spk_kambing.sql         # File database MySQL
🚀 Cara Instalasi (XAMPP)
Salin folder spk-kambing ke dalam C:\xampp\htdocs\.

Jalankan Apache dan MySQL di XAMPP Control Panel.

Buka phpMyAdmin (http://localhost/phpmyadmin), buat database bernama spk_kambing, lalu Import file spk_kambing.sql.

Sesuaikan konfigurasi database di config/koneksi.php jika perlu.

Akses aplikasi di browser:

Halaman Pengguna: http://localhost/spk-kambing/

Halaman Admin: http://localhost/spk-kambing/admin/

Buat Akun Admin Baru: http://localhost/spk-kambing/admin/buat_admin.php

👥 Penyusun
Ikrima Zulfa Fahira — 2405101088

Amelia Dwi Anasya — 2405101035

Dosen Pengampu: Yessi Yunitasari, S.Kom., M.Cs.

📚 Referensi
Fakhriyah, N. N., Bimantoro, F., & Wijaya, I. G. P. S. (2021). Sistem Pakar Diagnosis Penyakit pada Kambing dengan Metode Forward Chaining dan Certainty Factor. JTIKA, Vol. 3, No. 1, Maret 2021, hlm. 72–84. ISSN: 2657-0327.
