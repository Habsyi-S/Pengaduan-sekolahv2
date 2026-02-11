<?php

    include '../koneksi.php';
    include '../function.php';

    $data_aspirasi = ambilaspirasi($conn, "ORDER BY id_aspirasi DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Sekolah - APP</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Style -->
     <link rel="stylesheet" href="../asset/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="bi bi-buildings"></i>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link" href="input_aspirasi.php">Input Aspirasi</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="#">Daftar Aspirasi</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="judul text-center text-primary">
            <h2 class="fw-bold"><i class="bi bi-table px-2 fs-2"></i> Daftar Aspirasi</h2>
        </div>

    <div class="d-flex justify-content-end">
        <a href="input_aspirasi.php" class="btn btn-info text-white py-2 my-4">+ Buat Laporan Baru</a>
    </div>

    <div class="row row-cols-1 row-cols-md-2">
        <?php
            while ($data = mysqli_fetch_array($data_aspirasi)) {
        ?>
        <div class="col mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between py-2 bg-primary-subtle align-items-center">
                    <h5>Tentang <?= $data['ket_kategori'] ?></h5>
                    <?= labelstatus($data['status']) ?>
                </div>
                <div class="card-body lh-sm">
                    <p class="card-title"><span class="fw-semibold">Lokasi : </span><?= $data['lokasi'] ?></p>
                    <p class="card-text"><span class="fw-semibold">Keterangan : </span><?= $data['ket'] ?></p>
                    <span class="bg-primary-subtle rounded p-2"><?= $data['feedback'] ?></span>
                </div>
            </div>
        </div>
        <?php
            }
        ?>
    </div>

        <!-- Footer -->
        <footer class="text-center my-5">
            <span class="text-muted">2026 &copy; Habsyi</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>