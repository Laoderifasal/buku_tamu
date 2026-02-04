<?php
include 'koneksi.php';

if (isset($_POST['btn-login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo var_dump($_POST);
    $query = "SELECT * FROM admin WHERE username = '$username' and password='$password' ";
    $sql = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($sql);
    if ($data > 0) {
        session_start();
        $_SESSION['login'] = '';
        $_SESSION['notiflogin'] = 'Berhasil';
        header("location: index.php");
    } else {
        session_start();
        $_SESSION['notiflogin'] = 'Gagal';
        header("location: index.php");
    }
}

if (isset($_GET['btn-logout'])) {
    session_start();
    unset($_SESSION['login']);
    $_SESSION['notiflogin'] = 'logout';
    header("location: index.php");
}

if (isset($_POST['btn-tambah-pegawai'])) {
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $status = $_POST['status'];

    $query = "INSERT INTO pegawai(nama, telepon, status) VALUES('$nama', '$telepon', '$status')";

    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_pegawai.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_pegawai.php");
    }
}

if (isset($_POST['btn-ubah-pegawai'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $status = $_POST['status'];

    $query = "UPDATE pegawai SET nama='$nama', telepon='$telepon', status='$status' WHERE id='$id'";
    $sql = mysqli_query($conn, $query);

    if ($sql) {
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_pegawai.php");
    } else {
        header("location: data_pegawai.php");
    }
}

if (isset($_POST['btn-hapus-pegawai'])) {
    $id = $_POST['id'];
    $query = "DELETE from pegawai WHERE id='$id'";
    session_start();

    try {
        mysqli_query($conn, $query);
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_pegawai.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus.";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_pegawai.php");
    }
}

if (isset($_POST['btn-tambah-tujuan'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $bidang = $_POST['bidang'];
    $telepon = $_POST['telepon'];

    $query = "INSERT INTO tujuan(nama, jabatan, bidang, telepon) VALUES('$nama', '$jabatan', '$bidang', '$telepon')";

    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_tujuan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_tujuan.php");
    }
}

if (isset($_POST['btn-ubah-tujuan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $bidang = $_POST['bidang'];
    $telepon = $_POST['telepon'];

    $query = "UPDATE tujuan SET nama='$nama', jabatan='$jabatan', bidang='$bidang', telepon='$telepon' WHERE id='$id'";

    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_tujuan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Ubah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_tujuan.php");
    }
}

if (isset($_POST['btn-hapus-tujuan'])) {
    $id = $_POST['id'];
    $query = "DELETE from tujuan WHERE id='$id'";
    session_start();

    try {
        mysqli_query($conn, $query);
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_tujuan.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus.";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_tujuan.php");
    }
}

if (isset($_POST['btn-tambah-keperluan'])) {
    $nama = $_POST['nama'];
    $tujuan = $_POST['tujuan'];

    $query = "INSERT INTO keperluan (nama, tujuan) VALUES('$nama', '$tujuan')";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_keperluan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_keperluan.php");
    }
}


if (isset($_POST['btn-ubah-keperluan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $tujuan = $_POST['tujuan'];

    $query = "UPDATE keperluan SET nama='$nama', tujuan='$tujuan' WHERE id='$id'";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_keperluan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Ubah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_keperluan.php");
    }
}

if (isset($_POST['btn-hapus-keperluan'])) {
    $id = $_POST['id'];
    $query = "DELETE from keperluan WHERE id='$id'";
    session_start();

    try {
        mysqli_query($conn, $query);
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_keperluan.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_keperluan.php");
    }
}

if (isset($_POST['btn-tambah-tamu'])) {

    $waktu = $_POST['waktu'];
    $nama = $_POST['nama'];
    $instansi = $_POST['instansi'];
    $telepon = $_POST['telepon'];
    $jumlah = $_POST['jumlah'];
    $keperluan = $_POST['keperluan'];
    $pegawai = $_POST['pegawai'];
    $tujuan = $_POST['tujuan'];
    $keterangan = $_POST['keterangan'];
    $imageData = $_POST['imageData'];

    $base64_image = explode('base64,', $imageData);
    $image_type_aux = explode(';', $imageData);
    $image_type = explode('/', $image_type_aux[0])[1];
    $file_name = date("s-i-d-m-Y") . "." . $image_type;
    $file_path = "assets/images/foto/" . $file_name;
    file_put_contents($file_path, base64_decode($base64_image[1]));

    $query = "INSERT INTO tamu(waktu, nama, instansi, telepon, jumlah, keperluan, pegawai, tujuan, keterangan, foto)
        VALUES('$waktu', '$nama', '$instansi', '$telepon', '$jumlah', '$keperluan', '$pegawai', '$tujuan', '$keterangan', '$file_name')";

    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_tamu.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_tamu.php");
    }
}

if (isset($_POST['btn-ubah-tamu'])) {
    $id = $_POST['id'];

    $nama = $_POST['nama'];
    $instansi = $_POST['instansi'];
    $telepon = $_POST['telepon'];
    $jumlah = $_POST['jumlah'];
    $keperluan = $_POST['keperluan'];
    $pegawai = $_POST['pegawai'];
    $tujuan = $_POST['tujuan'];
    $keterangan = $_POST['keterangan'];

    $query = "UPDATE tamu SET nama='$nama', instansi='$instansi', telepon='$telepon', jumlah='$jumlah', keperluan='$keperluan', pegawai='$pegawai', tujuan='$tujuan', keterangan='$keterangan' WHERE id = '$id'";

    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_tamu.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Ubah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_tamu.php");
    }
}

if (isset($_POST['btn-hapus-tamu'])) {
    $id = $_POST['id'];

    $query_select = "SELECT foto FROM tamu WHERE id = '$id'";
    $result_select = mysqli_query($conn, $query_select);
    $row = mysqli_fetch_assoc($result_select);
    $foto_filename = $row['foto'];

    $query_delete = "DELETE FROM tamu WHERE id = '$id'";

    try {
        mysqli_query($conn, $query_delete);
        $file_path = "assets/images/foto/" . $foto_filename;
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        session_start();
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_tamu.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_tamu.php");
    }
}

if (isset($_POST['btn-tambah-jabatan'])) {
    $nama = $_POST['nama'];

    $query = "INSERT INTO jabatan (nama) VALUES('$nama')";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_jabatan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_jabatan.php");
    }
}


if (isset($_POST['btn-ubah-jabatan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];

    $query = "UPDATE jabatan SET nama='$nama' WHERE id='$id'";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_jabatan.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Ubah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_jabatan.php");
    }
}

if (isset($_POST['btn-hapus-jabatan'])) {
    $id = $_POST['id'];
    $query = "DELETE FROM jabatan WHERE id='$id'";
    session_start();

    try {
        mysqli_query($conn, $query);
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_jabatan.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_jabatan.php");
    }
}

if (isset($_POST['btn-tambah-bidang'])) {
    $nama = $_POST['nama'];

    $query = "INSERT INTO bidang (nama) VALUES('$nama')";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Tambah';
        header("location: data_bidang.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Tambah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_bidang.php");
    }
}


if (isset($_POST['btn-ubah-bidang'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];

    $query = "UPDATE bidang SET nama='$nama' WHERE id='$id'";
    try {
        mysqli_query($conn, $query);
        session_start();
        $_SESSION['notifberhasil'] = 'Ubah';
        header("location: data_bidang.php");
    } catch (Exception $e) {
        session_start();
        $_SESSION['notifgagal'] = 'Ubah';
        $_SESSION['error_message'] = $e->getMessage();
        header("location: data_bidang.php");
    }
}

if (isset($_POST['btn-hapus-bidang'])) {
    $id = $_POST['id'];
    $query = "DELETE FROM bidang WHERE id='$id'";
    session_start();

    try {
        mysqli_query($conn, $query);
        $_SESSION['notifberhasil'] = 'Hapus';
        header("location: data_bidang.php");
    } catch (Exception $e) {
        $error = $e->getMessage();
        session_start();
        $_SESSION['notifgagal'] = 'Hapus';
        if (strstr($error, "Cannot delete or update a parent row")) {
            $error = "Data telah digunakan di tabel lain dan tidak bisa dihapus";
        }
        $_SESSION['error_message'] = $error;
        header("location: data_bidang.php");
    }
}

if (isset($_GET['btn-backup-db'])) {
    // Nama file backup
    $backup_file = 'backup_' . date("Y-m-d_H-i-s") . '.sql';

    // Jalankan perintah mysqldump untuk membuat backup
    $command = "mysqldump -h$host -u$username -p$password $database > $backup_file";
    system($command);

    // Periksa apakah backup berhasil
    if (file_exists($backup_file)) {
        // Set header untuk mengatur tipe konten dan memaksa unduhan
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $backup_file . '"');
        readfile($backup_file);

        // Hapus file backup setelah diunduh
        unlink($backup_file);

        // Hentikan eksekusi skrip
        exit;
    } else {
        echo "Backup database gagal!";
    }
}
