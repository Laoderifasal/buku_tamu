<?php
include 'koneksi.php';

$query = "INSERT INTO keperluan (nama, tujuan) VALUES
('Kunjungan Kerja', 1),
('Rapat Koordinasi', 2),
('Peninjauan Lapangan', 3),
('Sosialisasi Program', 4),
('Monitoring dan Evaluasi', 5)";

if (mysqli_query($conn, $query)) {
    echo "Data keperluan berhasil ditambahkan!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
