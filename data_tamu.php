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

                <?php include 'assets/template/notif.php' ?>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Data Tamu</h5>
                        <a href="buku_tamu.php" class="btn btn-success fw-semibold mb-3"><span>
                                <i class="ti ti-circle-plus me-1"></i><span>Tambah Data</a>
                        <div class="table-responsive">
                            <table class="table table-striped mb-0 align-middle text-wrap">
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
                                            <h6 class="fw-semibold mb-0">Status</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Aksi</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT tamu.*, keperluan.nama AS nama_keperluan,  pegawai.nama AS nama_pegawai, tujuan.bidang AS bidang_tujuan, tujuan.nama AS nama_tujuan, tujuan.telepon AS telepon_tujuan
                                    FROM tamu 
                                    JOIN keperluan ON tamu.keperluan = keperluan.id 
                                    JOIN pegawai ON tamu.pegawai = pegawai.id 
                                    JOIN tujuan ON tamu.tujuan = tujuan.id
                                    ORDER BY waktu DESC";
                                    $sql = mysqli_query($conn, $query);
                                    $no = 1;
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>

                                        <!--  Modal Detail -->
                                        <div class="modal modal-blur fade" id="modal-detail-<?= $no ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-semibold">Detail Tamu</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="waktu" class="form-label">Waktu</label>
                                                                    <input type="text" class="form-control" id="waktu" value="<?= $data['waktu'] ?>" disabled>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="nama" class="form-label">Nama</label>
                                                                    <input type="text" class="form-control" name="nama" value="<?= $data['nama'] ?>" disabled>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="instansi" class="form-label">Jabatan/Instansi/Asal</label>
                                                                    <input type="text" class="form-control" name="instansi" value="<?= $data['instansi'] ?>" disabled>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <div class="col-6">
                                                                        <label for="telepon" class="form-label">Telepon</label>
                                                                        <input type="text" class="form-control" name="telepon" value="<?= $data['telepon'] ?>" disabled>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <label for="telepon" class="form-label">Jumlah
                                                                            Tamu</label>
                                                                        <input type="number" class="form-control" name="jumlah" value="<?= $data['jumlah'] ?>" disabled>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="pegawai" class="form-label">Pegawai</label>
                                                                    <select name="pegawai" class="form-select" disabled>
                                                                        <option value="" disabled>Pilih Pegawai</option>
                                                                        <?php
                                                                        $sql3 = mysqli_query($conn, "SELECT * FROM pegawai");
                                                                        while ($data3 = mysqli_fetch_array($sql3)) {
                                                                        ?>
                                                                            <option value="<?= $data3['id'] ?>" <?php if ($data['pegawai'] == $data3['id']) {
                                                                                                                    echo "selected";
                                                                                                                } ?>>
                                                                                <?= $data3['nama'] ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>

                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="keperluan" class="form-label">Keperluan</label>
                                                                    <select name="keperluan" class="form-select" id="" disabled>
                                                                        <option value="" disabled>Pilih Keperluan
                                                                        </option>
                                                                        <?php
                                                                        $sql2 = mysqli_query($conn, "SELECT * FROM keperluan");
                                                                        while ($data2 = mysqli_fetch_array($sql2)) {
                                                                        ?>
                                                                            <option value="<?= $data2['id'] ?>" <?php if ($data['keperluan'] == $data2['id']) {
                                                                                                                    echo "selected";
                                                                                                                } ?>>
                                                                                <?= $data2['nama'] ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="tujuan" class="form-label">Tujuan</label>
                                                                    <select name="" class="form-select" id="" disabled>
                                                                        <option value="" disabled>Pilih Tujuan</option>
                                                                        <?php
                                                                        $sql4 = mysqli_query($conn, "SELECT tujuan.*, jabatan.nama AS nama_jabatan, bidang.nama AS nama_bidang FROM tujuan JOIN jabatan ON tujuan.jabatan = jabatan.id JOIN bidang ON tujuan.bidang = bidang.id ORDER BY jabatan.id");
                                                                        while ($data4 = mysqli_fetch_array($sql4)) {
                                                                        ?>
                                                                            <option value="<?= $data4['id'] ?>" <?php if ($data['tujuan'] == $data4['id']) {
                                                                                                                    echo "selected";
                                                                                                                } ?>>
                                                                                <?= $data4['nama_jabatan'] . " "  . $data4['nama_bidang'] . " - " . $data4['nama'] ?>
                                                                            </option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                                    <input type="text" class="form-control" name="keterangan" value="<?= $data['keterangan'] ?>" disabled>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label for="uploadedImage" class="form-label">Foto</label>
                                                                        <img src="<?= "assets/images/foto/" . $data['foto'] ?>" alt="Foto Tamu" style="display: flex; max-width: 162px;">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="mb-3">
                                                                            <label for="status" class="form-label">Status</label>
                                                                            <div style="display: flex;">
                                                                                <?php if ($data['status'] == "Y") { ?>
                                                                                    <span class="badge bg-success rounded-3 fw-semibold small">Terkirim</span>
                                                                                <?php } else if ($data['status'] == "N") { ?>
                                                                                    <span class="badge bg-danger rounded-3 fw-semibold small">Belum
                                                                                        Terkirim</span>
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!--  Modal Ubah -->
                                        <div class="modal modal-blur fade" id="modal-ubah-<?= $no ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-semibold">Ubah Tamu</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="proses.php" method="post">
                                                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="mb-3">
                                                                        <label for="waktu" class="form-label">Waktu</label>
                                                                        <input type="text" class="form-control" id="waktu" value="<?= $data['waktu'] ?>" disabled>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="nama" class="form-label">Nama</label>
                                                                        <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama" value="<?= $data['nama'] ?>" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="instansi" class="form-label">Jabatan/Instansi/Asal</label>
                                                                        <input type="text" class="form-control" name="instansi" placeholder="Masukkan Jabatan/Instansi/Asal" value="<?= $data['instansi'] ?>" required>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <div class="col-6">
                                                                            <label for="telepon" class="form-label">Telepon</label>
                                                                            <input type="text" class="form-control" name="telepon" placeholder="Masukkan Nomor Telepon" value="<?= $data['telepon'] ?>" required>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label for="telepon" class="form-label">Jumlah
                                                                                Tamu</label>
                                                                            <input type="number" class="form-control" name="jumlah" placeholder="Masukkan Jumlah Tamu" value="<?= $data['jumlah'] ?>" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="pegawai" class="form-label">Pegawai</label>
                                                                        <select name="pegawai" class="form-select" required>
                                                                            <option value="" disabled>Pilih Pegawai</option>
                                                                            <?php
                                                                            $sql3 = mysqli_query($conn, "SELECT * FROM pegawai");
                                                                            while ($data3 = mysqli_fetch_array($sql3)) {
                                                                            ?>
                                                                                <option value="<?= $data3['id'] ?>" <?php if ($data['pegawai'] == $data3['id']) {
                                                                                                                        echo "selected";
                                                                                                                    } ?>>
                                                                                    <?= $data3['nama'] ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>

                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <div class="mb-3">
                                                                        <label for="keperluan" class="form-label">Keperluan</label>
                                                                        <select name="keperluan" class="form-select" required>
                                                                            <option value="" disabled>Pilih Keperluan
                                                                            </option>
                                                                            <?php
                                                                            $sql2 = mysqli_query($conn, "SELECT * FROM keperluan");
                                                                            while ($data2 = mysqli_fetch_array($sql2)) {
                                                                            ?>
                                                                                <option value="<?= $data2['id'] ?>" <?php if ($data['keperluan'] == $data2['id']) {
                                                                                                                        echo "selected";
                                                                                                                    } ?>>
                                                                                    <?= $data2['nama'] ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="tujuan" class="form-label">Tujuan</label>
                                                                        <select name="tujuan" class="form-select" required>
                                                                            <option value="" disabled>Pilih Tujuan</option>
                                                                            <?php
                                                                            $sql4 = mysqli_query($conn, "SELECT tujuan.*, jabatan.nama AS nama_jabatan, bidang.nama AS nama_bidang FROM tujuan JOIN jabatan ON tujuan.jabatan = jabatan.id JOIN bidang ON tujuan.bidang = bidang.id ORDER BY jabatan.id");
                                                                            while ($data4 = mysqli_fetch_array($sql4)) {
                                                                            ?>
                                                                                <option value="<?= $data4['id'] ?>" <?php if ($data['tujuan'] == $data4['id']) {
                                                                                                                        echo "selected";
                                                                                                                    } ?>>
                                                                                    <?= $data4['nama_jabatan'] . " "  . $data4['nama_bidang'] . " - " . $data4['nama'] ?>
                                                                                </option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="keterangan" class="form-label">Keterangan</label>
                                                                        <input type="text" class="form-control" name="keterangan" placeholder="Masukkan Keterangan" value="<?= $data['keterangan'] ?>">
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label for="uploadedImage" class="form-label">Foto</label>
                                                                            <img src="<?= "assets/images/foto/" . $data['foto'] ?>" alt="Foto Tamu" style="display: flex; max-width: 162px;">
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="mb-3">
                                                                                <label for="status" class="form-label">Status</label>
                                                                                <div style="display: flex;">
                                                                                    <?php if ($data['status'] == "Y") { ?>
                                                                                        <span class="badge bg-success rounded-3 fw-semibold small">Terkirim</span>
                                                                                    <?php } else if ($data['status'] == "N") { ?>
                                                                                        <span class="badge bg-danger rounded-3 fw-semibold small">Belum
                                                                                            Terkirim</span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button type="submit" name="btn-ubah-tamu" class="btn btn-primary me-1"><span>
                                                                    <i class="ti ti-device-floppy me-1"></i><span>Simpan</button>
                                                            <a href="#" class="btn btn-outline-dark" data-bs-dismiss="modal"><span>
                                                                    <i class="ti ti-arrow-back-up me-1"></i><span>Kembali</a>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Hapus -->
                                        <div class="modal modal-blur fade" id="modal-hapus-<?= $no; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-3 text-danger icon-lg" width="60" height="60" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                                                            <path d="M12 9v4" />
                                                            <path d="M12 17h.01" />
                                                        </svg>
                                                        <h5 class="fw-semibold mb-3">Apakah Anda yakin?</h5>
                                                        <div class="text-muted">Apakah Anda benar-benar ingin menghapus data
                                                            ini?
                                                            Tindakan
                                                            ini tidak dapat dikembalikan.</div>
                                                        <form action="proses.php" method="post">
                                                            <input type="hidden" class="form-control" name="id" value="<?= $data['id']; ?>">
                                                            <a href="#" class="btn btn-outline-dark mt-3" data-bs-dismiss="modal"><span>
                                                                    <i class="ti ti-arrow-back-up me-1"></i><span>Batal</a>
                                                            <button type="submit" class="btn btn-danger mt-3 ms-1" name="btn-hapus-tamu"><span>
                                                                    <i class="ti ti-trash me-1"></i><span>Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal WhatsApp -->
                                        <div class="modal modal-blur fade" id="modal-wa-<?= $no; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document" style="max-width: 430px;">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-3 text-success icon-lg" width="60" height="60" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" />
                                                            <path d="M12 8v3" />
                                                            <path d="M12 14v.01" />
                                                        </svg>
                                                        <h5 class="fw-semibold mb-3">Apakah Anda yakin?</h5>
                                                        <div class="text-muted">Pastikan bahwa data yang akan dikirim sudah
                                                            benar. Data yang telah dikirim tidak dapat diubah lagi.</div>
                                                        <input type="hidden" class="form-control" name="id" value="<?= $data['id']; ?>">
                                                        <a href="#" class="btn btn-outline-dark mt-3" data-bs-dismiss="modal"><span>
                                                                <i class="ti ti-arrow-back-up me-1"></i><span>Batal</a>
                                                        <a href="api/kirim_pesan.php?id=<?= $data['id']; ?>&telepon_tujuan=<?= $data['telepon_tujuan']; ?>&nama_tujuan=<?= $data['nama_tujuan']; ?>&nama=<?= $data['nama']; ?>&jumlah=<?= $data['jumlah']; ?>&waktu=<?= $data['waktu']; ?>&instansi=<?= $data['instansi']; ?>&nama_keperluan=<?= $data['nama_keperluan']; ?>&keterangan=<?= $data['keterangan']; ?>&nama_pegawai=<?= $data['nama_pegawai']; ?>&foto=<?= $data['foto']; ?>" type="submit" class="btn btn-success mt-3 ms-1" name="btn-hapus-tamu <?php if ($data['status'] == 'Y') {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    echo "disabled";
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                } ?>"><span>
                                                                <i class="ti ti-brand-whatsapp me-1"></i></span>Kirim</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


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
                                                <?php if ($data['status'] == "Y") { ?>
                                                    <span class="badge bg-success rounded-3 fw-semibold small">Terkirim</span>
                                                <?php } else if ($data['status'] == "N") { ?>
                                                    <span class="badge bg-danger rounded-3 fw-semibold small">Belum
                                                        Terkirim</span>
                                                <?php } ?>
                                            </td>

                                            <td class="border-bottom-0">
                                                <div class="d-flex align-items-center gap-1">
                                                    <span class="btn btn-sm btn-success <?php if ($data['status'] == 'Y') {
                                                                                            echo "disabled";
                                                                                        } ?>" data-bs-toggle="modal" data-bs-target="#modal-wa-<?= $no ?>"><i class="ti ti-brand-whatsapp"></i></span>
                                                    <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal-detail-<?= $no ?>"><i class="ti ti-info-circle"></i></a>
                                                    <span class="btn btn-sm btn-warning <?php if ($data['status'] == 'Y') {
                                                                                            echo "disabled";
                                                                                        } ?>" data-bs-toggle="modal" data-bs-target="#modal-ubah-<?= $no ?>"><i class="ti ti-edit"></i></span>
                                                    <span class="btn btn-sm btn-danger <?php if ($data['status'] == 'Y') {
                                                                                            echo "disabled";
                                                                                        } ?>" data-bs-toggle="modal" data-bs-target="#modal-hapus-<?= $no ?>"><i class="ti ti-trash"></i></span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php $no++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>

    <?php include 'assets/template/botbar.php' ?>

</body>

</html>