<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan Upah</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result { margin-top: 20px; padding: 15px; border: 2px solid #28a745; background-color: #f1fff1; border-radius: 8px; }
        .total-gaji { color: #007bff; font-weight: bold; font-size: 1.6em; }
        .kembali { margin-top: 20px; display: block; }
    </style>
</head>
<body>

    <h1>Hasil Perhitungan Upah Karyawan</h1>

    <?php
    // Definisikan konstanta upah dan batas jam kerja
    $UPAH_NORMAL_PER_JAM = 2000;
    $UPAH_LEMBUR_PER_JAM = 3000;
    $BATAS_JAM_NORMAL = 48;

    // Cek apakah data jam_kerja diterima dari formulir
    if (isset($_POST['jam_kerja'])) {

        // 1. Ambil dan konversi nilai jam kerja
        $jam_kerja = (int)$_POST['jam_kerja'];

        // 2. Tentukan Jam Normal dan Jam Lembur
        $jam_normal = 0;
        $jam_lembur = 0;

        if ($jam_kerja > $BATAS_JAM_NORMAL) {
            $jam_normal = $BATAS_JAM_NORMAL;
            $jam_lembur = $jam_kerja - $BATAS_JAM_NORMAL;
        } else {
            $jam_normal = $jam_kerja;
            $jam_lembur = 0;
        }

        // 3. Hitung Upah
        $upah_normal = $jam_normal * $UPAH_NORMAL_PER_JAM;
        $upah_lembur = $jam_lembur * $UPAH_LEMBUR_PER_JAM;
        $total_upah = $upah_normal + $upah_lembur;

        // 4. Tampilkan Hasil
        echo '<div class="result">';
        echo '<h3>Rincian Perhitungan</h3>';
        echo 'Total jam kerja minggu ini: <strong>' . $jam_kerja . ' jam</strong><br>';
        echo '---<br>';
        
        echo '💰 Upah jam normal (' . $jam_normal . ' jam Rp ' . number_format($UPAH_NORMAL_PER_JAM, 0, ',', '.') . '): Rp ' . number_format($upah_normal, 0, ',', '.') . '<br>';
        
        if ($jam_lembur > 0) {
            echo '🚨 Upah jam lembur (' . $jam_lembur . ' jam Rp ' . number_format($UPAH_LEMBUR_PER_JAM, 0, ',', '.') . '): Rp ' . number_format($upah_lembur, 0, ',', '.') . '<br>';
        } else {
            echo 'Tidak ada jam lembur.<br>';
        }

        echo '<hr>';
        echo 'Total upah diterima: <div class="total-gaji">Rp ' . number_format($total_upah, 0, ',', '.') . '</div>';
        echo '</div>';

    } else {
        // Jika file diakses tanpa data POST
        echo '<p>⚠️ Kesalahan: Anda Harus memasukkan jumlah jam kerja melalui formulir.</p>';
    }
    ?>
    
    <a href="soal2.html" class="kembali">← Lakukan Perhitungan Baru</a>

</body>
</html>