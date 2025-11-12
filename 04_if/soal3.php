<?php
$UPAH_LEMBUR_PER_JAM = 3000;
$BATAS_JAM_NORMAL = 48;

// Array asosiatif untuk menyimpan upah normal per jam berdasarkan golongan
$upah_normal_map = [
    'A' => 4000,
    'B' => 5000,
    'C' => 6000,
    'D' => 7500,
];

// Inisialisasi variabel hasil
$pesan_error = '';
$jam_kerja = 0;
$golongan = '';
$upah_normal_per_jam = 0;
$jam_normal = 0;
$jam_lembur = 0;
$upah_normal = 0;
$upah_lembur = 0;
$total_upah = 0;

// Cek apakah formulir telah disubmit dan data yang diperlukan ada
if (isset($_POST['jam_kerja'], $_POST['golongan'])) {
    
    $jam_kerja = (int)$_POST['jam_kerja'];
    $golongan = strtoupper(trim($_POST['golongan']));

    // 1. Ambil Upah Normal berdasarkan Golongan
    if (array_key_exists($golongan, $upah_normal_map)) {
        $upah_normal_per_jam = $upah_normal_map[$golongan];
    } else {
        $pesan_error = 'Golongan karyawan tidak valid.';
    }

    // Hanya lanjutkan perhitungan jika tidak ada error
    if (empty($pesan_error)) {
        
        // 2. Tentukan Jam Normal dan Jam Lembur
        if ($jam_kerja > $BATAS_JAM_NORMAL) {
            $jam_normal = $BATAS_JAM_NORMAL;
            $jam_lembur = $jam_kerja - $BATAS_JAM_NORMAL;
        } else {
            $jam_normal = $jam_kerja;
            $jam_lembur = 0;
        }

        // 3. Hitung Upah
        $upah_normal = $jam_normal * $upah_normal_per_jam;
        $upah_lembur = $jam_lembur * $UPAH_LEMBUR_PER_JAM;
        $total_upah = $upah_normal + $upah_lembur;
    }
} else {
    $pesan_error = 'Anda harus mengisi formulir terlebih dahulu.';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan Upah</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result-box { margin-top: 20px; padding: 15px; border-radius: 8px; }
        .success { border: 2px solid #28a745; background-color: #f1fff1; }
        .error { border: 2px solid #dc3545; background-color: #fff0f0; color: #dc3545; }
        .total-gaji { color: #007bff; font-weight: bold; font-size: 1.6em; margin-top: 10px; }
        .kembali { margin-top: 20px; display: inline-block; padding: 10px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>Hasil Perhitungan Upah Karyawan</h1>

    <?php if (!empty($pesan_error)): ?>
        <div class="result-box error">
            <h3>Terjadi Kesalahan!</h3>
            <p><?php echo $pesan_error; ?></p>
        </div>
    <?php else: ?>
        <div class="result-box success">
            <h3>Rincian Upah Karyawan Golongan <?php echo $golongan; ?></h3>
            <p><strong>Total Jam Kerja:</strong> <?php echo $jam_kerja; ?> jam</p>
            <hr>
            
            <p><strong>💰 Upah Normal:</strong></p>
            <p>
                <?php echo $jam_normal; ?> jam Rp <?php echo number_format($upah_normal_per_jam, 0, ',', '.'); ?>/jam<br>
                Subtotal: Rp <?php echo number_format($upah_normal, 0, ',', '.'); ?>
            </p>

            <p><strong>🚨 Upah Lembur:</strong></p>
            <p>
                <?php echo $jam_lembur; ?> jam Rp <?php echo number_format($UPAH_LEMBUR_PER_JAM, 0, ',', '.'); ?>/jam<br>
                Subtotal: Rp <?php echo number_format($upah_lembur, 0, ',', '.'); ?>
            </p>

            <hr>
            <p><strong>Total Upah Diterima:</strong></p>
            <div class="total-gaji">Rp <?php echo number_format($total_upah, 0, ',', '.'); ?></div>
        </div>
    <?php endif; ?>
    
    <a href="soal3.html" class="kembali">← Lakukan Perhitungan Baru</a>

</body>
</html>