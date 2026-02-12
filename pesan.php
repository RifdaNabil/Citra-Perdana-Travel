<?php
// Ambil pilihan user dari index
$id = $_GET['pilih'] ?? 0;

// Data paket wisata
$dataWisata = [
    ["Bali", 5500000],
    ["Lombok", 3500000],
    ["Raja Ampat", 2500000]
];

// Ambil data form
$nama = $_POST['nama'] ?? "";
$nik = $_POST['identitas'] ?? "";
$pilihWisata = $_POST['wisata'] ?? $id;
$jenisPaket = $_POST['jenis'] ?? "";
$jumlahPeserta = $_POST['jumlah'] ?? 1;
$tanggal = $_POST['tanggal'] ?? "";

// Layanan tambahan 
$dokumentasi = isset($_POST['dokumentasi']);
$asuransi = isset($_POST['asuransi']);
$antarjemput = isset($_POST['antarjemput']);

// Harga jenis paket
$hargaJenis = [
    "Reguler"=>0, 
    "Premium"=>1000000, 
    "VIP"=>2000000
];

// Biaya tambahan layanan
$biayaTambahan = [
    "dokumentasi" => 500000,
    "asuransi" => 300000,
    "antarjemput" => 400000
];

// Inisialisasi
$errors = [];
$diskon = 0;
$hitungTotal = 0;

//PROSES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi 
    if (!is_numeric($nik) || strlen($nik)!=16) $errors[] = "NIK harus 16 digit";
    if (empty($jenisPaket)) $errors[] = "Jenis paket harus dipilih";
    if (!is_numeric($jumlahPeserta) || $jumlahPeserta<1) $errors[] = "Jumlah peserta minimal 1";
    if (empty($tanggal)) $errors[] = "Tanggal keberangkatan wajib diisi";

    if (!$errors) {
        // Ambil harga paket
        $hargaPaket = 0;
        foreach ($dataWisata as $data) {
            if ($data[0]==$pilihWisata) $hargaPaket = $data[1];
        }

        // Total tambahan
        $totalTambahan = 0;
        if ($dokumentasi) $totalTambahan += $biayaTambahan['dokumentasi'];
        if ($asuransi) $totalTambahan += $biayaTambahan['asuransi'];
        if ($antarjemput) $totalTambahan += $biayaTambahan['antarjemput'];

        // Hitung subtotal
        $subtotal = ($hargaPaket + $hargaJenis[$jenisPaket]) * $jumlahPeserta + $totalTambahan;

        // Diskon nominal peserta >5
        if ($jumlahPeserta > 5) 
            $diskon = $subtotal * 0.1;

        // Total akhir
        $hitungTotal = $subtotal - $diskon;

        // Jika tombol pesan diklik
        if (isset($_POST['pesan'])) {
            echo "<script>
            alert(
                'Nama: $nama\\n' +
                'NIK: $nik\\n' +
                'Paket: $pilihWisata\\n' +
                'Jenis: $jenisPaket\\n' +
                'Jumlah Peserta: $jumlahPeserta\\n' +
                'Tanggal: $tanggal\\n' +
                'Dokumentasi: ".($dokumentasi?"Ya":"Tidak")."\\n' +
                'Asuransi: ".($asuransi?"Ya":"Tidak")."\\n' +
                'Antar Jemput: ".($antarjemput?"Ya":"Tidak")."\\n' +
                'Diskon: Rp ".number_format($diskon)."\\n' +
                'Total Bayar: Rp ".number_format($hitungTotal)."'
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
<nav class="navbar bg-body-secondary">
<div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">Citra Perdana Travel</a>
</div>
</nav>

<section class="container mt-5">
<div class="card">
<div class="card-header text-center bg-body-secondary">
    <h3>Form Pemesanan</h3>
</div>
<div class="card-body">

<?php if ($errors) { ?>
<div class="alert alert-danger">
    <ul>
    <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
    </ul>
</div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nama Pemesan</label>
        <input type="text" class="form-control" value="<?= $nama ?>" name="nama">
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Identitas</label>
        <input type="text" class="form-control" value="<?= $nik ?>" name="identitas">
    </div>

    <div class="mb-3">
        <label class="form-label">Pilih Paket Wisata</label>
        <select name="wisata" class="form-control">
            <?php foreach ($dataWisata as $data) { ?>
                <option value="<?= $data[0] ?>" <?= $data[0]==$pilihWisata?'selected':'' ?>><?= $data[0] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis Paket</label><br>
        <?php foreach ($hargaJenis as $key => $val) { ?>
            <input type="radio" name="jenis" value="<?= $key ?>" <?= $jenisPaket==$key?'checked':'' ?>> <?= $key ?>
        <?php } ?><br>
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah Peserta</label>
        <input type="number" class="form-control" name="jumlah" value="<?= $jumlahPeserta ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Keberangkatan</label>
        <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Tambahan Layanan</label><br>
        <input type="checkbox" name="dokumentasi" <?= $dokumentasi ? 'checked' : '' ?>> Dokumentasi +Rp 500.000<br>
        <input type="checkbox" name="asuransi" <?= $asuransi ? 'checked' : '' ?>> Asuransi +Rp 300.000<br>
        <input type="checkbox" name="antarjemput" <?= $antarjemput ? 'checked' : '' ?>> Antar Jemput +Rp 400.000<br>
    </div>

    <button class="btn btn-primary mb-3" name="hitung">Hitung Total</button>

    <div class="mb-3">
        <label class="form-label">Total Harga</label>
        <input type="text" class="form-control" value="<?= $hitungTotal ? 'Rp '.number_format($hitungTotal) : '' ?>" readonly>
    </div>

    <button class="btn btn-success" name="pesan">Pesan</button>
</form>

</div>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
