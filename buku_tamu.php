<!doctype html>
<html lang="en">

<?php include 'assets/template/header.php' ?>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <?php include 'assets/template/sidebar.php' ?>

        <!--  Main wrapper -->
        <div class="body-wrapper">

            <?php include 'assets/template/topbar.php' ?>

            <div class="container-fluid">

                <div class="card">
                    <div class="card-body row">
                        <h5 class="card-title fw-semibold mb-4">Buku Tamu</h5>
                        <form action="proses.php" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="waktu" class="form-label">Waktu</label>
                                        <input type="text" class="form-control" id='waktu' name="waktu" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="instansi" class="form-label">Jabatan/Instansi/Asal</label>
                                        <input type="text" class="form-control" name="instansi"
                                            placeholder="Masukkan Jabatan/Instansi/Asal" required>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="telepon" class="form-label">Telepon</label>
                                            <input type="text" class="form-control" name="telepon"
                                                placeholder="Masukkan Nomor Telepon" required>
                                        </div>
                                        <div class="col-6">
                                            <label for="telepon" class="form-label">Jumlah Tamu</label>
                                            <input type="number" class="form-control" name="jumlah" min="1"
                                                placeholder="Masukkan Jumlah Tamu" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pegawai" class="form-label">Pegawai</label>
                                        <select class="form-select" name="pegawai" required>
                                            <option value="" selected disabled>Pilih Pegawai</option>
                                            <?php
                                            $query = "SELECT * FROM pegawai WHERE status='Y'";
                                            $sql = mysqli_query($conn, $query);
                                            while ($data = mysqli_fetch_array($sql)) { ?><option
                                                value="<?= $data['id'] ?>"><?= $data['nama'] ?></option>";
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="keperluan" class="form-label">Keperluan</label>
                                            <select class="form-select" name="keperluan" id="dropdownA" required>
                                                <option value="" selected disabled>Pilih Keperluan</option>
                                                <?php
                                                $query = "SELECT * FROM keperluan";
                                                $sql = mysqli_query($conn, $query);
                                                while ($data = mysqli_fetch_array($sql)) { ?><option
                                                    value="<?= $data['id'] ?>" data="<?= $data['tujuan'] ?>">
                                                    <?= $data['nama'] ?></option>";
                                                <?php
                                                }
                                                ?>
                                            </select>

                                        </div>
                                        <div class="col-6">
                                            <label for="tujuan" class="form-label">Tujuan</label>
                                            <select class="form-select" name="tujuan" id="dropdownB" required>
                                                <option value="" selected disabled>Pilih Tujuan</option>
                                                <?php
                                                $sql = mysqli_query($conn, "SELECT tujuan.*, jabatan.nama AS nama_jabatan, bidang.nama AS nama_bidang FROM tujuan JOIN jabatan ON tujuan.jabatan = jabatan.id JOIN bidang ON tujuan.bidang = bidang.id ORDER BY jabatan.id");
                                                while ($data = mysqli_fetch_array($sql)) {
                                                ?>
                                                <option value="<?= $data['id'] ?>">
                                                    <?= $data['nama_jabatan'] . " "  . $data['nama_bidang'] . " - " . $data['nama'] ?>
                                                </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="instansi" class="form-label">Keterangan</label>
                                        <input type="text" class="form-control" name="keterangan"
                                            placeholder="Masukkan Keterangan">
                                    </div>
                                    <div class="mb-3">
                                        <label for="uploadedImage" class="form-label">Foto</label>
                                        <div class="row">
                                            <div id="cameraContainer" class="col-md-6 mb-3">
                                            </div>
                                            <div id="hasilFoto" class="col-md-6 mb-3" style="display:none;">
                                                <img id="hasilTangkapan" src="" alt="Hasil Tangkapan" class="img-fluid">
                                            </div>
                                        </div>
                                        <input type="" id="imageData" name="imageData" style="display:none;" required>
                                        <button type="button" id="ambilFoto" class="btn btn-outline-primary"><span>
                                                <i class="ti ti-camera me-1"></i>Ambil Foto
                                            </span></button>
                                        <button type="button" id="retakeFoto" class="btn btn-outline-warning"
                                            style="display:none;"><span>
                                                <i class="ti ti-refresh"></i>
                                            </span></button><br>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-primary me-1" name="btn-tambah-tamu"><span>
                                            <i class="ti ti-device-floppy me-1"></i>
                                        </span>Tambah</button>
                                    <a href="buku_tamu.php" class="btn btn-outline-danger"><span>
                                            <i class="ti ti-refresh me-1"></i>
                                        </span>Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>

    <?php include 'assets/template/botbar.php' ?>

    <script src="assets/js/foto.js"></script>
    <script src="assets/js/realtime.js"></script>

</body>

</html>