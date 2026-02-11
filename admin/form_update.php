<?php
include '../koneksi.php';
$id = $_GET['id'];

// Query JOIN untuk mengambil detail keluhan dari input_aspirasi dan status dari aspirasi
$query = "SELECT a.id_aspirasi, k.ket_kategori, i.lokasi, i.ket, a.status, a.feedback
          FROM input_aspirasi i
          JOIN kategori k ON i.id_kategori = k.id_kategori
          JOIN siswa s ON i.nis = s.nis
          LEFT JOIN aspirasi a ON i.id_aspirasi = a.id_aspirasi
          WHERE i.id_aspirasi = '$id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi & Tanggapi Aspirasi</title>
</head>
<body>
    <h2>Verifikasi Aspirasi Siswa</h2>
    
    <table border="0" cellpadding="5">
        <tr>
            <td><strong>Kategori</strong></td>
            <td>: <?php echo $data['ket_kategori']; ?></td>
        </tr>
        <tr>
            <td><strong>Lokasi</strong></td>
            <td>: <?php echo $data['lokasi']; ?></td>
        </tr>
        <tr>
            <td><strong>Isi Laporan</strong></td>
            <td>: <?php echo $data['ket']; ?></td>
        </tr>
    </table>

    <form action="../proses.php" method="post">
    <input type="hidden" name="id_aspirasi" value="<?php echo $id; ?>">
    
    <label for="">Status :</label>
    <select name="status" id="">
        <option value="Menunggu">Menunggu</option>
        <option value="Proses">Proses</option>
        <option value="Selesai">Selesai</option>
    </select>
    <br><br>

    <label for="">Feedback :</label>
    <textarea name="feedback" id="" rows="4"></textarea>
    <br><br>

    <button type="submit" name="update">Update</button>
    </form>
</body>
</html>