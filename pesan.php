<?php
// Ambil pilihan user dari index
$id = $_GET['pilih'] ?? 0;

// Data paket wisata
$dataWisata = [
    ["Bali", 5500000],
    ["Lombok", 3500000],
    ["Raja Ampat", 2500000]
];

// Harga jenis paket
$hargaJenis = [
    "Reguler" => 0, 
    "Premium" => 1000000, 
    "VIP" => 2000000
];

// Biaya tambahan layanan
$biayaTambahan = [
    "dokumentasi" => 500000,
    "asuransi" => 300000,
    "antarjemput" => 400000
];

// Ambil data form
$nama = $_POST['nama'] ?? "";
$nik = $_POST['identitas'] ?? "";
$pilihWisata = $_POST['wisata'] ?? $id;
$jenisPaket = $_POST['jenis'] ?? "";
$jumlahPeserta = $_POST['jumlah'] ?? 1;
$tanggal = $_POST['tanggal'] ?? "";

// cek centang Layanan tambahan 
$dokumentasi = isset($_POST['dokumentasi']);
$asuransi = isset($_POST['asuransi']);
$antarjemput = isset($_POST['antarjemput']);

// Inisialisasi
$errors = [];
$hargaPaket = 0;
$totalTambahan = 0;
$diskon = 0;
$hitungTotal = 0;

// PROSES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi
    if (!is_numeric($nik) || strlen($nik) != 16) {
        $errors[] = "NIK harus 16 digit";
    }
    if (empty($jenisPaket)) {
        $errors[] = "Jenis paket harus dipilih";
    }
    if (!is_numeric($jumlahPeserta) || $jumlahPeserta < 1) {
        $errors[] = "Jumlah peserta minimal 1";
    }
    if (empty($tanggal)) {
        $errors[] = "Tanggal keberangkatan wajib diisi";
    }

    if (!$errors) {

        // Ambil harga paket
        foreach ($dataWisata as $data) {
            if ($data[0] == $pilihWisata) {
                $hargaPaket = $data[1];
            }
        }

        // Total tambahan
        if ($dokumentasi) {
            $totalTambahan += $biayaTambahan['dokumentasi'];
        }
        if ($asuransi) {
            $totalTambahan += $biayaTambahan['asuransi'];
        }
        if ($antarjemput) {
            $totalTambahan += $biayaTambahan['antarjemput'];
        }

        // Hitung subtotal
        $subtotal = ($hargaPaket + $hargaJenis[$jenisPaket]) * $jumlahPeserta + $totalTambahan;

        // Diskon untuk peserta >5
        if ($jumlahPeserta > 5) {
            $diskon = $subtotal * 0.1;
        }

        // Total akhir
        $hitungTotal = $subtotal - $diskon;

        // Jika tombol pesan diklik
        if (isset($_POST['pesan'])) {
            echo "<script>
                alert(
                    'Nama: $nama\\n' +
                    'NIK: $nik\\n' +
                    'Paket Wisata: $pilihWisata\\n' +
                    'Jenis Paket: $jenisPaket\\n' +
                    'Jumlah Peserta: $jumlahPeserta\\n' +
                    'Tanggal: $tanggal\\n' +
                    'Dokumentasi: " . ($dokumentasi ? "Ya" : "Tidak") . "\\n' +
                    'Asuransi: " . ($asuransi ? "Ya" : "Tidak") . "\\n' +
                    'Antar Jemput: " . ($antarjemput ? "Ya" : "Tidak") . "\\n' +
                    'Diskon: Rp " . number_format($diskon) . "\\n' +
                    'Total Bayar: Rp " . number_format($hitungTotal) . "'
                );
                window.location.href='index.php';
            </script>";
            exit;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pemesanan - Citra Perdana Travel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar bg-body-secondary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">Citra Perdana Travel</a>
        </div>
    </nav>

    <!-- FORM -->
    <section class="container mt-5">
        <div class="card">
            <div class="card-header text-center bg-body-secondary">
                <h3>Form Pemesanan</h3>
            </div>
        <div class="card-body">
            <!-- PESAN ERROR -->
            <?php if ($errors) { ?>
                <div class="alert alert-danger">
                    <ul>
                    <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
                    </ul>
                </div>
            <?php } ?>

            <form method="POST">
                <!-- INPUTAN NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama Pemesan</label>
                    <input type="text" class="form-control" value="<?= $nama ?>" name="nama">
                </div>
                <!-- INPUTAN NIK -->
                <div class="mb-3">
                    <label class="form-label">Nomor Identitas</label>
                    <input type="text" class="form-control" value="<?= $nik ?>" name="identitas">
                </div>
                <!-- DROPDOWN PAKET -->
                <div class="mb-3">
                    <label class="form-label">Pilih Paket Wisata</label>
                    <select name="wisata" class="form-control">
                        <?php foreach ($dataWisata as $data) { ?>
                            <option value="<?= $data[0] ?>" <?= $data[0]==$pilihWisata?'selected':'' ?>><?= $data[0] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <!-- RADIO JENIS -->
                <div class="mb-3">
                    <label class="form-label">Jenis Paket</label><br>
                        <?php foreach ($hargaJenis as $harga => $value) { ?>
                    <input type="radio" name="jenis" value="<?= $harga ?>" <?= $jenisPaket==$harga?'checked':'' ?>> <?= $harga ?>
                    <?php } ?>
                </div>
                <!-- INPUTAN JUMLAH -->
                <div class="mb-3">
                    <label class="form-label">Jumlah Peserta</label>
                    <input type="number" class="form-control" name="jumlah" value="<?= $jumlahPeserta ?>">
                </div>
                <!-- TANGGAL -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Keberangkatan</label>
                    <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>">
                </div>
                <!-- TAMBAHAN -->
                <div class="mb-3">
                    <label class="form-label">Tambahan Layanan</label><br>
                    <input type="checkbox" name="dokumentasi" <?= $dokumentasi ? 'checked' : '' ?>> Dokumentasi +Rp 500.000<br>
                    <input type="checkbox" name="asuransi" <?= $asuransi ? 'checked' : '' ?>> Asuransi +Rp 300.000<br>
                    <input type="checkbox" name="antarjemput" <?= $antarjemput ? 'checked' : '' ?>> Antar Jemput +Rp 400.000<br>
                </div>
                <!-- TOMBOL HITUNG -->
                <button class="btn btn-primary mb-3" name="hitung">Hitung Total</button>
                <!-- TOTAL -->
                <div class="mb-3">
                    <label class="form-label">Total Harga</label>
                    <input type="text" class="form-control" value="<?= $hitungTotal ? 'Rp '.number_format($hitungTotal) : '' ?>" readonly>
                </div>
                <!-- TOMBOL PESAN -->
                <button class="btn btn-success" name="pesan">Pesan</button>
            </form>
        </div>
        </div>
    </section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
