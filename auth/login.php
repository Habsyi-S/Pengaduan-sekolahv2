<?php 

include '../koneksi.php';
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: ../admin/dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);

        $_SESSION['admin'] = $data['username'];
        $_SESSION['status_login'] = true;

        echo "<script>
                alert('Login Berhasil!');
                window.location='../admin/dashboard.php';
                </script>";
    } else {
        echo "<script>
                alert('Username atau Password Salah!');
                window.location='login.php'
                </script>";
    }
}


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
    <div class="content container my-5">
        <div class="py-3">
            <a href="../index.php" class="back link-underline link-underline-opacity-0 text-muted px-2"><i class="bi bi-arrow-left px-2"></i> Kembali</a>
        </div>
        <div class="judul text-center text-success">
            <i class="bi bi-person-circle fs-1"></i>
            <h2 class="fw-bold">Login</h2>
        </div>

        <form method="post">
            <div class="mb-4">
                <label for="" class="form-label">Username :</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-4">
            <label for="" class="form-label">Password :</label>
            <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-success mt-4 fs-5"><i class="bi bi-box-arrow-in-right px-2"></i>Login</button>
        </form>

        <!-- Footer -->
        <footer class="text-center py-4">
            <span class="text-muted">2026 &copy; Habsyi</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>