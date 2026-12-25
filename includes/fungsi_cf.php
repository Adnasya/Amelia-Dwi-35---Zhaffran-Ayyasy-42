<?php

function hitungCF($nilaiCF) {

    // Jika tidak ada gejala yang cocok
    if (count($nilaiCF) == 0) {
        return 0;
    }

    // Mengambil nilai CF pertama
    $hasil = $nilaiCF[0];

    // Menggabungkan nilai CF berikutnya
    for ($i = 1; $i < count($nilaiCF); $i++) {

        $hasil = $hasil + ($nilaiCF[$i] * (1 - $hasil));

    }

    // Mengembalikan hasil perhitungan
    return $hasil;

}

?>