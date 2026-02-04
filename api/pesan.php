<?php
include '../koneksi.php';

$id = $_GET['id'];
$target = $_GET['telepon_tujuan'];
$nama_tujuan = $_GET['nama_tujuan'];
$nama = $_GET['nama'];
$jumlah = $_GET['jumlah'];

$date = $_GET['waktu'];
$date_string = $date;
$timestamp = strtotime($date_string);
$waktu = date('H:i', $timestamp);

$instansi = $_GET['instansi'];
$nama_keperluan = $_GET['nama_keperluan'];
$nama_pegawai = $_GET['nama_pegawai'];
$foto = $_GET['foto'];

// Kirim notifikasi WhatsApp menggunakan Twilio API
// Pastikan untuk mengganti placeholder dengan informasi yang sesuai

require_once '../vendor/autoload.php';
$twilio_token = '73748caa4a876b214bfa44cb4eecf9d7';             //ubah token
$twilio_whatsapp_number = 'whatsapp:+6282231069409';
$recipient_number = "whatsapp:+$target";


$client = new Twilio\Rest\Client($twilio_sid, $twilio_token);

$url = "https://boa-needed-turkey.ngrok-free.app/bukutamu/assets/images/foto/$foto";

$message = $client->messages->create(
    "whatsapp:+$target",
    array(
        "from" => "whatsapp:$twilio_whatsapp_number",
        "body" => "Halo Bapak/Ibu *$nama_tujuan*.\n\nKami menginformasikan bahwa terdapat Tamu...",
        "mediaUrl" => [$url] // Jika kirim gambar
    )
);


$response = get_headers($url, 1);
$status_code = $response[0];

// echo $status_code;

if ($status_code == "HTTP/1.1 200 OK") {
    $query = "UPDATE tamu SET status='Y' WHERE id='$id'";
    mysqli_query($conn, $query);

    session_start();
    $_SESSION['notifberhasil'] = 'Kirim';
    $_SESSION['pesan'] = "Data berhasil dikirimkan ke nomor WhatsApp tujuan (<b>$nama_tujuan - $target</b>).";
    header("location: ../data_tamu.php");
} else {
    session_start();
    $_SESSION['notifgagal'] = 'Kirim';
    $_SESSION['error_message'] = "";
    header("location: ../data_tamu.php");
}