<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nis = $_POST['nis'];
    $kategori = $_POST['id_kategori'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket = mysqli_real_escape_string($conn, $_POST['ket']);

    $query1 = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) 
    VALUES ('$nis', '$kategori', '$lokasi', '$ket')";

    $simpan = mysqli_query($conn, $query1);

    if ($simpan) {
        $id_terakhir = mysqli_insert_id($conn);

        $query2 = "INSERT INTO aspirasi (id_aspirasi, id_kategori, feedback) VALUES ('$id_terakhir', '$kategori' ,'-')";

        mysqli_query($conn, $query2);

        echo "<script>
                alert('Pengaduan berhasil di kirim!');
                window.location='siswa/daftar_aspirasi.php';
              </script>";
    }else {
        echo "Gagal di kirim" . mysqli_error($conn);
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id_aspirasi'];
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    $query = "UPDATE aspirasi SET status = '$status', feedback = '$feedback' WHERE id_aspirasi = '$id'";

    $update = mysqli_query($conn, $query);

    if ($update) {
        echo "<script>
                alert('Data Berhasil Diperbarui!');
                window.location='admin/dashboard.php';
              </script>";
    } else {
        echo "Gagal di Update" . mysqli_connect_error($conn);
    }
    
}

// Cek apakah ada kiriman GET dengan name 'hapus'
if (isset($_GET['hapus'])) {
    
    // Ambil ID dari $_GET
    $id_hapus = $_GET['id'];

    // Eksekusi Query
    $query_hapus = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = '$id_hapus'");

    $query_hapus2 = mysqli_query($conn, "DELETE FROM input_aspirasi WHERE id_aspirasi = '$id_hapus'");

    if ($query_hapus2) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location= 'admin/dashboard.php';
              </script>";
    } else {
        echo "Gagal di Hapus" . mysqli_connect_error($conn);
    }
}



