<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Sekolah - APP</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Style -->
     <link rel="stylesheet" href="asset/style.css">
  </head>
  <body>
    <div class="content container my-5 py-5">
        <div class="judul text-center text-primary">
            <i class="bi bi-buildings"></i>
            <h3>Pengaduan Sarana Sekolah</h3>
            <p class="text-muted">Laporkan kerusakan fasilitas sekolah dengan cepat demi kenyamanan belajar bersama</p>
        </div>

        <div class="d-flex nav-menu">
            <a href="siswa/input_aspirasi.php" class="btn btn-info text-white my-3 py-3"><i class="bi bi-pencil-square px-2"></i>Input Aspirasi</a>
            <a href="siswa/daftar_aspirasi.php" class="btn btn-primary my-3 py-3"><i class="bi bi-table px-2"></i>Daftar Aspirasi</a>
            <span class="text-muted text-center">----- Hanya Admin ------</span>
            <a href="auth/login.php" class="btn btn-success my-3 py-3"><i class="bi bi-person-lock px-2"></i>Login Admin</a>
        </div>

        <footer class="text-center mt-5">
            <span class="text-muted">2026 &copy; Habsyi</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>