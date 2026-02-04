<?php

$token = "quvCT3GMX8nnzemoEEJw";
$target = $_GET['telepon_tujuan'];
$nama_tujuan = $_GET['nama_tujuan'];
$nama = $_GET['nama'];
$date = $_GET['waktu'];

$date_string = $date;
$timestamp = strtotime($date_string);
$waktu = date('H:i', $timestamp);

$instansi = $_GET['instansi'];
$nama_keperluan = $_GET['nama_keperluan'];
$nama_pegawai = $_GET['nama_pegawai'];

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.fonnte.com/send',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array(
    'target' => $target,
    'message' => "Halo Bapak/Ibu *$nama_tujuan*.\n\nKami menginformasikan bahwa terdapat Tamu, berikut detailnya:\n\n \nNama: *$nama*\nInstansi: *$instansi*\nKeperluan: *$nama_keperluan*\nPegawai Piket: *$nama_pegawai*\nWaktu: *$waktu* WITA\n\nTerima Kasih" 
  ),
  CURLOPT_HTTPHEADER => array(
    "Authorization: $token"
  ),
));

$response = curl_exec($curl);
if (curl_errno($curl)) {
  $error_msg = curl_error($curl);
}
curl_close($curl);

if (isset($error_msg)) {
  echo $error_msg;
}
echo $response;