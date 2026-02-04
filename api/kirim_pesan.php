<?php
include '../koneksi.php';

// $token = "MV+DuHRE_TW+-EyQe!AK";
// $token = "ajkC+D#ZrShG95x+LJuv";
// $token = "x97nk9WxzVDW4quSQEET";
$token = "dgdiMZPpNZF3aSe9SmuF";    //087866100830( Fasal)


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
$keterangan = $_GET['keterangan'];
$nama_pegawai = $_GET['nama_pegawai'];

if ($keterangan != "") {
  $str_ket = "Keterangan: *$keterangan*\n";
} else {
  $str_ket = "";
}
$message = "Halo Bapak/Ibu *$nama_tujuan*.\n\nKami menginformasikan bahwa terdapat Tamu, berikut detailnya:\n\nNama: *$nama*\nJumlah Tamu: *$jumlah*\nInstansi: *$instansi*\nKeperluan: *$nama_keperluan*\n" . $str_ket . "Pegawai Piket: *$nama_pegawai*\nWaktu: *$waktu WITA*\n\nTerima Kasih";



$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.fonnte.com/send', // Ganti jika pakai Twilio
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array(
    'message' => $message,
    'target' => $target
  ),
  CURLOPT_HTTPHEADER => array(
    "Authorization: $token"
  ),
));

$response = curl_exec($curl);
$error_msg = curl_error($curl);
curl_close($curl);

if ($error_msg) {
    echo "cURL Error: " . $error_msg;
} else {
    echo "Response API: " . $response; // Debugging untuk melihat isi response API
}

$json_response = json_decode($response, true);

// Tambahkan debugging untuk memastikan API mengembalikan response yang benar
if (isset($json_response['status']) && $json_response['status'] === true) {
    echo "Pesan berhasil dikirim!"; // Pastikan ini muncul di browser

    $query = "UPDATE tamu SET status='Y' WHERE id='$id'";
    mysqli_query($conn, $query);

    session_start();
    $_SESSION['notifberhasil'] = 'Kirim';
    $_SESSION['pesan'] = "Data berhasil dikirimkan ke nomor WhatsApp tujuan (<b>$nama_tujuan - $target</b>).";
    header("location: ../data_tamu.php");
    exit();
} else {
    echo "Gagal mengirim pesan!"; // Tambahkan debugging untuk tahu masalahnya
    echo "<pre>";
    print_r($json_response);
    echo "</pre>";

    session_start();
    $_SESSION['notifgagal'] = 'Kirim';
    $_SESSION['error_message'] = "";
    header("location: ../data_tamu.php");
    exit();
}
