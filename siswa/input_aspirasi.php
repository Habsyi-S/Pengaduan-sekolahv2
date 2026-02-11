<?php
    include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Sekolah - APP</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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
            <a class="nav-link active" href="#">Input Aspirasi</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="daftar_aspirasi.php">Daftar Aspirasi</a>
            </li>
        </ul>
        </div>
    </div>
    </nav>

    <!-- Form Input -->
     <div class="content container my-5">
        <div class="judul text-center py-4 text-primary">
        <h2 class="fw-bold"><i class="bi bi-pencil-square px-2 fs-2"></i>Input Pengaduan</h2>
        </div>

        <form action="../proses.php" method="post">
            <div class="mb-3">
                <label for="" class="form-label">NIS :</label>
                <select name="nis" id="pilih_nis" data-placeholder="-- Pilih NIS --" class="form-select">
                    <option></option>
                <?php
                    $sql = mysqli_query($conn,"SELECT * FROM siswa");

                    while ($data = mysqli_fetch_array($sql)) {
                        echo "<option value='$data[nis]'>$data[nis]</option>";
                    }
                ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Kategori :</label>
                <select name="id_kategori" id="" class="form-select">
                    <option selected>-- Pilih Kategori --</option>
                    <option value="1">Fasilitas Rusak</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Lokasi :</label>
                <input type="text" name="lokasi" class="form-control">
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Keterangan :</label>
                <textarea name="ket" id="" rows="4" class="form-control"></textarea>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary w-100"><i class="bi bi-send-fill px-2"></i>Kirim</button>
        </form>

        <!-- Footer -->
        <footer class="text-center py-4">
            <span class="text-muted">2026 &copy; Habsyi</span>
        </footer>
    </div>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
     <script>
        $( '#pilih_nis' ).select2( {
            theme: "bootstrap-5",
            width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
            placeholder: $( this ).data( 'placeholder' ),
            allowClear: true,
        } );
     </script>
</body>
</html>