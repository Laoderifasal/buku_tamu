<!doctype html>
<html lang="en">

<?php
include 'assets/template/header.php';
if (!isset($_SESSION['login'])) {
    header("location: index.php");
} ?>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <?php include 'assets/template/sidebar.php' ?>

        <!--  Main wrapper -->
        <div class="body-wrapper">

            <?php include 'assets/template/topbar.php' ?>

            <div class="container-fluid">

                <?php include 'assets/template/notif.php' ?>

                <!--  Modal  Tambah -->
                <div class="modal modal-blur fade" id="modal-tambah" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-semibold">Tambah Pegawai</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="proses.php" method="post">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama"
                                            maxlength="30">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Telepon</label>
                                        <input type="text" class="form-control" name="telepon"
                                            placeholder="Masukkan Nomor Telepon" maxlength="14">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status">
                                            <option value="Y" selected>Aktif</option>
                                            <option value="N">Tidak Aktif</option>
                                        </select>
                                    </div>
                                    <button type=" submit" name="btn-tambah-pegawai" class="btn btn-primary me-1"><span>
                                            <i class="ti ti-device-floppy me-1"></i><span>Simpan</button>
                                    <a href="#" class="btn btn-outline-dark" data-bs-dismiss="modal"><span>
                                            <i class="ti ti-arrow-back-up me-1"></i><span>Kembali</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Data Pegawai</h5>
                        <a href="#" class="btn btn-success mb-3" data-bs-toggle="modal"
                            data-bs-target="#modal-tambah"><span>
                                <i class="ti ti-circle-plus me-1"></i><span>Tambah Data</a>
                        <div class="table-responsive">
                            <table class="table table-striped text-nowrap mb-0 align-middle">
                                <thead class="text-dark fs-4">
                                    <tr>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">No</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Nama</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Telepon</h6>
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
                                    $query = "SELECT * FROM pegawai";
                                    $sql = mysqli_query($conn, $query);
                                    $no = 1;
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                    <!--  Modal  Ubah -->
                                    <div class="modal modal-blur fade" id="modal-ubah-<?= $no; ?>" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-semibold">Ubah Pegawai</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="proses.php" method="post">
                                                        <input type="hidden" class="form-control" name="id"
                                                            value="<?= $data['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="nama"
                                                                value="<?= $data['nama']; ?>"
                                                                placeholder="Masukkan Nama" maxlength="30" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Telepon</label>
                                                            <input type="text" class="form-control" name="telepon"
                                                                value="<?= $data['telepon']; ?>"
                                                                placeholder="Masukkan Nomor Telepon" maxlength="14"
                                                                required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="form-select" name="status" required>
                                                                <option value="Y" <?php if ($data['status'] == 'Y') {
                                                                                            echo "selected";
                                                                                        } ?>>Aktif</option>
                                                                <option value="N" <?php if ($data['status'] == 'N') {
                                                                                            echo "selected";
                                                                                        } ?>>Tidak Aktif</option>
                                                            </select>
                                                        </div>
                                                        <button type="submit" name="btn-ubah-pegawai"
                                                            class="btn btn-primary me-1"><span>
                                                                <i
                                                                    class="ti ti-device-floppy me-1"></i><span>Simpan</button>
                                                        <a href="#" class="btn btn-outline-dark"
                                                            data-bs-dismiss="modal"><span>
                                                                <i
                                                                    class="ti ti-arrow-back-up me-1"></i><span>Kembali</a>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Hapus -->
                                    <div class="modal modal-blur fade" id="modal-hapus-<?= $no; ?>" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="icon mb-3 text-danger icon-lg" width="60" height="60"
                                                        viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" />
                                                        <path d="M12 9v4" />
                                                        <path d="M12 17h.01" />
                                                    </svg>
                                                    <h5 class="fw-semibold mb-3">Apakah Anda yakin?</h5>
                                                    <div class="text-muted">Apakah Anda benar-benar ingin menghapus data
                                                        ini?
                                                        Tindakan
                                                        ini tidak dapat dikembalikan.</div>
                                                    <form action="proses.php" method="post">
                                                        <input type="hidden" class="form-control" name="id"
                                                            value="<?= $data['id']; ?>">
                                                        <a href="#" class="btn btn-outline-dark mt-3"
                                                            data-bs-dismiss="modal"><span>
                                                                <i class="ti ti-arrow-back-up me-1"></i><span>Batal</a>
                                                        <button type="submit" class="btn btn-danger mt-3 ms-1"
                                                            name="btn-hapus-pegawai"><span>
                                                                <i class="ti ti-trash me-1"></i><span>Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <tr>
                                        <td class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0"><?= $no; ?></h6>
                                        </td>
                                        <td class="border-bottom-0">
                                            <p class="mb-0 fw-normal"><?= $data['nama']; ?></p>
                                        </td>
                                        <td class="border-bottom-0">
                                            <p class="mb-0 fw-normal"><?= $data['telepon']; ?></p>
                                        </td>
                                        <td class="border-bottom-0">
                                            <?php if ($data['status'] == "Y") { ?>
                                            <span class="badge bg-success rounded-3 fw-semibold small">Aktif</span>
                                            <?php } else if ($data['status'] == "N") { ?>
                                            <span class="badge bg-danger rounded-3 fw-semibold small">Tidak
                                                Aktif</span>
                                            <?php } ?>
                                        </td>
                                        <td class="border-bottom-0">
                                            <div class="d-flex align-items-center gap-1">
                                                <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#modal-ubah-<?= $no; ?>"><i
                                                        class="ti ti-edit"></i></a>
                                                <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#modal-hapus-<?= $no; ?>"><i
                                                        class="ti ti-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                        $no++;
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

    <?php include 'assets/template/botbar.php' ?>

</body>

</html>