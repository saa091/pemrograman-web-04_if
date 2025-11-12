<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pengecekan Kabisat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result { margin-top: 20px; padding: 15px; border: 1px solid #ddd; background-color: #f0f8ff; border-radius: 5px; }
        .kabisat { color: #008000; font-weight: bold; font-size: 1.2em; }
        .bukan-kabisat { color: #cc0000; font-weight: bold; font-size: 1.2em; }
        .kembali { margin-top: 20px; display: block; }
    </style>
</head>
<body>

    <h1>Hasil Pengecekan Tahun Kabisat</h1>

    <?php
    // Cek apakah data tahun diterima dari formulir
    if (isset($_POST['tahun'])) {
        // 1. Ambil dan bersihkan nilai tahun
        $tahun = (int)$_POST['tahun'];

        // 2. Lakukan Pengecekan Tahun Kabisat
        // Aturan: Habis dibagi 400 ATAU (Habis dibagi 4 DAN Tidak habis dibagi 100)
        $is_kabisat = false;
        if (($tahun % 400 == 0) || (($tahun % 4 == 0) && ($tahun % 100 != 0))) {
            $is_kabisat = true;
        }

        // 3. Tampilkan Hasil
        echo '<div class="result">';
        echo 'Tahun yang dicek: <strong>' . $tahun . '</strong><br><br>';

        if ($is_kabisat) {
            echo 'Status: <span class="kabisat">✅ ' . $tahun . ' adalah Tahun Kabisat.</span>';
        } else {
            echo 'Status: <span class="bukan-kabisat">❌ ' . $tahun . ' BUKAN Tahun Kabisat.</span>';
        }
        echo '</div>';

    } else {
        // Jika diakses langsung tanpa data POST
        echo '<div class="result">⚠️ Anda harus memasukkan tahun melalui formulir.</div>';
    }
    ?>
    
    <a href="soal1.html" class="kembali">← Kembali ke Formulir</a>

</body>
</html>