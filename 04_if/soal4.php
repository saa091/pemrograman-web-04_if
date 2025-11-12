<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jumlah Hari Dalam Bulan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .result-box { padding: 15px; border: 2px solid #007bff; background-color: #e6f0ff; border-radius: 8px; max-width: 500px; }
        .highlight { font-weight: bold; color: #dc3545; font-size: 1.2em; }
    </style>
</head>
<body>

    <h1>📅 Pengecekan Jumlah Hari Dalam Bulan Saat Ini</h1>

    <?php
    // 1. Ambil nomor bulan saat ini (1=Januari, 12=Desember)
    // Fungsi date('n') mengembalikan angka bulan tanpa nol di depan.
    $bulan_angka = date('n');

    // 2. Ambil tahun saat ini untuk pengecekan tahun kabisat (jika Februari)
    $tahun = date('Y');
    
    // 3. Pengecekan Tahun Kabisat (Fungsi bantu)
    // Tahun kabisat jika habis dibagi 400 ATAU (habis dibagi 4 TAPI tidak habis dibagi 100)
    $is_kabisat = (($tahun % 400 == 0) || (($tahun % 4 == 0) && ($tahun % 100 != 0)));

    // Variabel untuk menyimpan nama bulan dan jumlah hari
    $nama_bulan = '';
    $jumlah_hari = 0;

    // 4. Implementasi Konsep SWITCH
    switch ($bulan_angka) {
        // Bulan dengan 31 hari
        case 1: // Januari
        case 3: // Maret
        case 5: // Mei
        case 7: // Juli
        case 8: // Agustus
        case 10: // Oktober
        case 12: // Desember
            $jumlah_hari = 31;
            break;

        // Bulan dengan 30 hari
        case 4: // April
        case 6: // Juni
        case 9: // September
        case 11: // November
            $jumlah_hari = 30;
            break;

        // Bulan Februari (Kasus khusus: Kabisat)
        case 2: // Februari
            $nama_bulan = 'Februari';
            if ($is_kabisat) {
                $jumlah_hari = 29;
                $keterangan = " (Tahun Kabisat: " . $tahun . ")";
            } else {
                $jumlah_hari = 28;
                $keterangan = " (Bukan Tahun Kabisat: " . $tahun . ")";
            }
            break;
            
        default:
            $jumlah_hari = 0;
            $nama_bulan = 'Bulan Tidak Diketahui';
            $keterangan = '';
    }

    // Tentukan nama bulan untuk bulan-bulan lain (kecuali Februari yang sudah diatur di case 2)
    if ($bulan_angka != 2) {
        $nama_bulan = date('F', mktime(0, 0, 0, $bulan_angka, 10)); // Mengambil nama bulan dalam bahasa Inggris default
        // Opsional: Jika ingin nama bulan dalam Bahasa Indonesia, bisa menggunakan array mapping atau intl extension.
        $keterangan = '';
    }
    
    // Tampilkan Hasil
    echo '<div class="result-box">';
    echo '<h3>Informasi Saat Ini:</h3>';
    echo '<p>Tahun: <strong>' . $tahun . '</strong></p>';
    echo '<p>Bulan Saat Ini: <strong>' . $nama_bulan . ' (' . $bulan_angka . ')</strong></p>';
    echo '<hr>';
    echo '<p>Jumlah hari dalam bulan ' . $nama_bulan . ' adalah: <span class="highlight">' . $jumlah_hari . ' hari' . ($keterangan ?? '') . '</span></p>';
    echo '</div>';
    ?>

</body>
</html>