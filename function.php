<?php

function ambilaspirasi($conn, $kondisi = ""){

    $query =    "SELECT a.id_aspirasi, s.nis, s.kelas, k.ket_kategori, i.lokasi, i.ket, a.status, a.feedback
                FROM input_aspirasi i
                JOIN kategori k ON i.id_kategori = k.id_kategori
                JOIN siswa s ON i.nis = s.nis
                LEFT JOIN aspirasi a ON i.id_aspirasi = a.id_aspirasi
                $kondisi";

    return mysqli_query($conn, $query);
};

function labelstatus($status){
    if ($status == 'Menunggu') {
        $class = "badge bg-dark";
    }elseif ($status == 'Proses') {
        $class = "badge bg-secondary";
    }elseif ($status == 'Selesai') {
        $class = "badge bg-success";
    }else {
        $class = "badge bg-info";
    }

    return "<span class='$class py-2'>$status</span>";
}