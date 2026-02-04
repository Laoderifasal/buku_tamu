<!doctype html>
<html lang="en">

<?php include 'assets/template/header.php' ?>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

        <?php include 'assets/template/sidebar.php' ?>

        <!--  Main wrapper -->
        <div class="body-wrapper">

            <?php include 'assets/template/topbar.php' ?>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <form action="" method="post">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Tanggal Awal</label>
                                                <input type="date" class="form-control" name="tgl_awal" value="<?= isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : ''; ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="instansi" class="form-label">Tanggal Akhir</label>
                                                <input type="date" class="form-control" name="tgl_akhir" value="<?= isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : ''; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="dt-buttons justify-content-start">
                                            <button type="submit" class="btn btn-primary"><span>
                                                    <i class="ti ti-search me-1"></i>
                                                </span>Cari</button>
                                            <a href="laporan.php" class="btn btn-outline-danger"><span>
                                                    <i class="ti ti-refresh me-1"></i>
                                                </span>Reset</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Get the input values from the form
                        $tgl_awal = $_POST["tgl_awal"];
                        $tgl_akhir = $_POST["tgl_akhir"];

                        $querytable = "SELECT tamu.*, keperluan.nama AS nama_keperluan,  pegawai.nama AS nama_pegawai, tujuan.bidang AS bidang_tujuan, tujuan.nama AS nama_tujuan, tujuan.telepon AS telepon_tujuan
                                                                FROM tamu 
                                                                JOIN keperluan ON tamu.keperluan = keperluan.id 
                                                                JOIN pegawai ON tamu.pegawai = pegawai.id 
                                                                JOIN tujuan ON tamu.tujuan = tujuan.id  
                                                                WHERE waktu BETWEEN '$tgl_awal' AND '$tgl_akhir'";
                        $sqltable = mysqli_query($conn, $querytable);
                        $no = 1; ?>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="filter" class="form-label">Berdasarkan</label>
                                        <fieldset>
                                            <select name="filter" class="form-select" id="mySelect">
                                                <option value="" selected>Semua Data</option>
                                                <optgroup label="Pegawai">
                                                    <?php
                                                    $query = "SELECT * FROM pegawai";
                                                    $sql = mysqli_query($conn, $query);
                                                    while ($data = mysqli_fetch_array($sql)) {
                                                    ?>
                                                        <option <?= " value='" . $data['nama'] . "'" ?>><?= $data['nama']; ?>
                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </optgroup>

                                                <optgroup label="Keperluan">
                                                    <?php
                                                    $query = "SELECT * FROM keperluan";
                                                    $sql = mysqli_query($conn, $query);
                                                    while ($data = mysqli_fetch_array($sql)) {
                                                    ?>
                                                        <option <?= " value='" . $data['nama'] . "'" ?>><?= $data['nama']; ?>
                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </optgroup>

                                                <optgroup label="Tujuan">
                                                    <?php
                                                    $query = "SELECT * FROM tujuan";
                                                    $sql = mysqli_query($conn, $query);
                                                    while ($data = mysqli_fetch_array($sql)) {
                                                    ?>
                                                        <option <?= " value='" . $data['nama'] . "'" ?>><?= $data['nama']; ?>
                                                        </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </optgroup>
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div id="btn"></div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="laporan" class="table table-striped mb-0 align-middle">
                                <thead class="text-dark fs-4 align-middle">
                                    <tr>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">No</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Waktu</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Nama</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Instansi</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Telepon</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Jumlah Tamu</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Keperluan</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Pegawai</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Tujuan</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($data = mysqli_fetch_array($sqltable)) { ?>

                                        <tr>
                                            <td class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0"><?= $no ?></h6>
                                            </td>
                                            <td class="border-bottom-0 text-nowrap">
                                                <p class="mb-0 fw-normal"><?= str_replace(" ", "<br>", $data['waktu']) ?>
                                                </p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['nama'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['instansi'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['telepon'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['jumlah'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['nama_keperluan'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['nama_pegawai'] ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?= $data['nama_tujuan'] ?></p>
                                            </td>
                                        </tr>

                                <?php
                                        $no++;
                                    }
                                }
                                ?>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    </div>

    <?php include 'assets/template/botbar2.php' ?>

</body>

</html>