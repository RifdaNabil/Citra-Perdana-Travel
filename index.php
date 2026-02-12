<?php
    $dataWisata= [
        ["Bali", 5500000, "Berhenti sejenak dari hiruk pikuk kota", "maratua.jpg"],
        ["Lombok", 3500000, "Nikmati keindahan alam surga bawah laut", "cermin.jpg"],
        ["Raja Ampat", 2500000, "Bermain bersama kawanan Ubur-ubur", "kakaban.jpg"]
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citra Perdana Travel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-body-secondary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">Citra Perdana Travel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
        <div class="navbar-nav fw-medium">
            <a class="nav-link" href="#paket">Paket Wisata</a>
            <a class="nav-link" href="#harga">Daftar Harga</a>
            <a class="nav-link" href="#tentang">Tentang Kami</a>
        </div>
        </div>
    </div>
    </nav>

    <!-- HERO -->
    <section class="container my-5 text-center">
        <div class="p-5">
            <h1>Selamat Datang di Citra Perdana Travel !</h1>
            <p>Kami Siap Menjadi Teman Perjalananmu</p>
            <a href="#paket" class="btn btn-dark btn-lg">Lihat Paket</a>
        </div>
    </section>

    <!-- VIDEO -->
    <div class="container">
        <video controls width="100%">
            <source src="img/video.mp4" type="video/mp4">
        </video>
    </div>
    <!-- DAFTAR WISATA -->
    <section id="paket" class="container my-5 text-center">
        <h3 class="mb-4">Paket Wisata</h3>
        <div class="row g-4">
            <?php foreach ($dataWisata as $data) { ?>
            <div class="col-4">
                <div class="card h-100 w-100">
                    <img src="img/<?= $data[3]; ?>" class="card-img-top" style="object-fit: cover; height: 200px;" alt="<?= $data[0]; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $data[0]; ?></h5>
                        <p class="card-text"><?= $data[2]; ?></p>
                        <p class="card-text fw-semibold">Rp <?= number_format($data[1],0,',','.') ?></p>
                        <a href="pesan.php?pilih=<?= $data[0] ?>" class="btn btn-primary stretched-link">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>

    <!-- DAFTAR HARGA -->
    <section id="harga" class="container my-5 text-center">
        <h3 class="mb-4">Daftar Harga Paket Wisata</h3>
        <table class="table table-bordered">
            <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Paket Wisata</th>
                <th>Harga</th>
            </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($dataWisata as $data) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data[0] ?></td>
                <td>Rp <?= number_format($data[1],0,',','.') ?></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </section>

    <!-- TENTANG KAMI -->
    <section id="tentang" class="bg-light py-5">
    <div class="container text-center">
        <h3>Tentang Kami</h3>
        <p class="mt-3">Selamat datang di Citra Perdana Travel, penyedia layanan wisata yang aman dan nyaman.</p>
        <p>Kami berlokasi di Jalan Propinsi</p>
        <p>Kepuasan pelanggan adalah prioritas utama kami.</p>
        <hr>
        <h5>Hubungi Kami</h5>
        <p> Alamat: Jalan Propinsi</p>
        <p> Telepon: +62 821-5497-5940</p>
        <p> Email: citraperdanatravel@gmail.com</p>
    </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-3 border-top">
        <small>&copy; 2026 Citra Perdana Travel</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>