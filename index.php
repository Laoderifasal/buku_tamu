<!doctype html>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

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

                <?php include 'assets/template/notif.php' ?>
                <!--  Pengunjung Harian -->
                <div class="row d-flex align-items-stretch">
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-start">
                                    <div class="col-8">
                                        <p class="fs-3 mb-1 fw-semibold">Pengunjung<br>Harian</p>
                                        <?php
                                        $query = "SELECT SUM(jumlah) AS jumlah_tamu
                                                    FROM tamu
                                                    WHERE DATE(waktu) = CURDATE();";
                                        $sql = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_array($sql);

                                        $query2 = "SELECT SUM(jumlah) AS jumlah_tamu
                                                    FROM tamu
                                                    WHERE DATE(waktu) = DATE_SUB(CURDATE(), INTERVAL 1 DAY);";
                                        $sql2 = mysqli_query($conn, $query2);
                                        $data2 = mysqli_fetch_array($sql2);

                                        $total_today = $data['jumlah_tamu'];
                                        $total_yesterday = $data2['jumlah_tamu'];

                                        if (empty($total_yesterday)) {
                                            $total_yesterday = 0;
                                        }

                                        if (empty($total_today)) {
                                            $total_today = 0;
                                        }

                                        $selisih = $total_today - $total_yesterday;
                                        ?>
                                        <h4 class="fw-semibold mb-3"><?= $total_today; ?> orang</h4>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-danger rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                <i class="ti ti-calendar fs-7"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="d-flex align-items-center pb-1">
                                        <?php if ($selisih < 0) { ?>
                                        <span
                                            class="me-2 rounded bg-light-danger d-flex align-items-center justify-content-center p-1">
                                            <i class="ti ti-arrow-down-right text-danger me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } else { ?>
                                        <span class="me-2 rounded bg-light-success d-flex align-items-center
                                            justify-content-center p-1">
                                            <i class="ti ti-arrow-up-right text-success me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } ?>
                                        <p class="fs-3 mb-0">dari kemarin</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!--  Pengunjung Mingguan -->
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-start">
                                    <div class="col-8">
                                        <p class="fs-3 mb-1 fw-semibold">Pengunjung<br>Mingguan</p>
                                        <?php
                                        $query = "SELECT SUM(jumlah) AS jumlah_tamu
                                                FROM tamu
                                                WHERE WEEK(waktu) = WEEK(CURDATE()) AND MONTH(waktu) = MONTH(CURDATE()) AND YEAR(waktu) = YEAR(CURDATE());";
                                        $sql = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_array($sql);

                                        $query2 = "SELECT SUM(jumlah) AS jumlah_tamu
                                                    FROM tamu
                                                    WHERE WEEK(waktu) = WEEK(DATE_SUB(CURDATE(), INTERVAL 1 WEEK)) AND MONTH(waktu) = MONTH(CURDATE()) AND YEAR(waktu) = YEAR(CURDATE());";
                                        $sql2 = mysqli_query($conn, $query2);
                                        $data2 = mysqli_fetch_array($sql2);

                                        $total_today = $data['jumlah_tamu'];
                                        $total_yesterday = $data2['jumlah_tamu'];

                                        if (empty($total_yesterday)) {
                                            $total_yesterday = 0;
                                        }

                                        if (empty($total_today)) {
                                            $total_today = 0;
                                        }

                                        $selisih = $total_today - $total_yesterday;
                                        ?>
                                        <h4 class="fw-semibold mb-3"><?= $total_today; ?> orang</h4>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-primary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                <i class="ti ti-calendar fs-7"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="d-flex align-items-center pb-1">
                                        <?php if ($selisih < 0) { ?>
                                        <span
                                            class="me-2 rounded bg-light-danger d-flex align-items-center justify-content-center p-1">
                                            <i class="ti ti-arrow-down-right text-danger me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } else { ?>
                                        <span class="me-2 rounded bg-light-success d-flex align-items-center
                                            justify-content-center p-1">
                                            <i class="ti ti-arrow-up-right text-success me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } ?>
                                        <p class="fs-3 mb-0">dari minggu lalu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Pengunjung Bulanan -->
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-start">
                                    <div class="col-8">
                                        <p class="fs-3 mb-1 fw-semibold">Pengunjung<br>Bulanan</p>
                                        <?php
                                        $query = "SELECT SUM(jumlah) AS jumlah_tamu
                                                FROM tamu
                                                WHERE MONTH(waktu) = MONTH(CURDATE()) AND YEAR(waktu) = YEAR(CURDATE());";
                                        $sql = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_array($sql);

                                        $query2 = "SELECT SUM(jumlah) AS jumlah_tamu
                                                    FROM tamu
                                                    WHERE MONTH(waktu) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(waktu) = YEAR(CURDATE());";
                                        $sql2 = mysqli_query($conn, $query2);
                                        $data2 = mysqli_fetch_array($sql2);

                                        $total_today = $data['jumlah_tamu'];
                                        $total_yesterday = $data2['jumlah_tamu'];

                                        if (empty($total_yesterday)) {
                                            $total_yesterday = 0;
                                        }

                                        if (empty($total_today)) {
                                            $total_today = 0;
                                        }

                                        $selisih = $total_today - $total_yesterday;
                                        ?>
                                        <h4 class="fw-semibold mb-3"><?= $total_today; ?> orang</h4>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-warning rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                <i class="ti ti-calendar fs-7"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="d-flex align-items-center pb-1">
                                        <?php if ($selisih < 0) { ?>
                                        <span
                                            class="me-2 rounded bg-light-danger d-flex align-items-center justify-content-center p-1">
                                            <i class="ti ti-arrow-down-right text-danger me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } else { ?>
                                        <span class="me-2 rounded bg-light-success d-flex align-items-center
                                            justify-content-center p-1">
                                            <i class="ti ti-arrow-up-right text-success me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } ?>
                                        <p class="fs-3 mb-0">dari bulan lalu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Pengunjung Tahunan -->
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-start">
                                    <div class="col-8">
                                        <p class="fs-3 mb-1 fw-semibold">Pengunjung<br>Tahunan</p>
                                        <?php
                                        $query = "SELECT SUM(jumlah) AS jumlah_tamu
                                                FROM tamu
                                                WHERE YEAR(waktu) = YEAR(CURDATE());";
                                        $sql = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_array($sql);

                                        $query2 = "SELECT SUM(jumlah) AS jumlah_tamu
                                                    FROM tamu
                                                    WHERE YEAR(waktu) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR));";
                                        $sql2 = mysqli_query($conn, $query2);
                                        $data2 = mysqli_fetch_array($sql2);

                                        $total_today = $data['jumlah_tamu'];
                                        $total_yesterday = $data2['jumlah_tamu'];

                                        if (empty($total_yesterday)) {
                                            $total_yesterday = 0;
                                        }

                                        if (empty($total_today)) {
                                            $total_today = 0;
                                        }

                                        $selisih = $total_today - $total_yesterday;
                                        ?>
                                        <h4 class="fw-semibold mb-3"><?= $total_today; ?> orang</h4>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-success rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                <i class="ti ti-calendar fs-7"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="d-flex align-items-center pb-1">
                                        <?php if ($selisih < 0) { ?>
                                        <span
                                            class="me-2 rounded bg-light-danger d-flex align-items-center justify-content-center p-1">
                                            <i class="ti ti-arrow-down-right text-danger me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } else { ?>
                                        <span class="me-2 rounded bg-light-success d-flex align-items-center
                                            justify-content-center p-1">
                                            <i class="ti ti-arrow-up-right text-success me-1"></i>
                                            <p class="text-dark me-1 fs-3 mb-0"><?= $selisih; ?></p>
                                        </span>
                                        <?php } ?>
                                        <p class="fs-3 mb-0">dari tahun lalu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--  Row 1 -->
                <div class="row">
                    <div class="col-lg-8 d-flex align-items-strech">
                        <div class="card w-100">
                            <div class="card-body">
                                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                                    <div class="mb-3 mb-sm-0">
                                        <h5 class="card-title fw-semibold">Statistik Tamu</h5>
                                    </div>
                                    <div>
                                        <select class="form-select" id="grafik" onchange="updateChart()">
                                            <option value="1">Harian</option>
                                            <option value="2">Bulanan</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="chart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="row">
                    <div class="row">
    <div class="col-lg-12">
        <div class="bg-white/50 backdrop-blur-lg shadow-lg rounded-lg p-6 border border-gray-200">
            <h5 class="text-xl font-bold mb-4 text-gray-700"> Riwayat Tamu</h5>
            <div class="space-y-4">
                <?php
                $query = "SELECT * FROM tamu ORDER BY waktu DESC LIMIT 3";
                $sql = mysqli_query($conn, $query);

                $icons = [
                    "Sekolah" => "fa-graduation-cap",
                    "Pemerintah" => "fa-landmark",
                    "Perusahaan" => "fa-building",
                    "Individu" => "fa-user",
                    "Organisasi" => "fa-users"
                ];

                while ($data = mysqli_fetch_array($sql)) {
                    $icon = $icons[$data['instansi']] ?? "fa-user-circle";
                ?>
                    <div class="flex items-center space-x-4 p-3 bg-white shadow-md rounded-lg">
                        <div class="flex flex-col items-center text-gray-600 text-xs">
                            <div class="h-10 w-10 flex items-center justify-center bg-blue-500 text-white rounded-full shadow-md">
                                <i class="fas <?= $icon ?>"></i>
                            </div>
                            <span class="mt-1 text-xxs"><?= date("d M", strtotime($data['waktu'])) ?></span>
                            <span class="text-xxs"><?= date("H:i", strtotime($data['waktu'])) ?></span>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-800 text-sm">
                                <span class="font-semibold"><?= $data['jumlah'] ?></span> dari
                                <span class="text-blue-500 font-medium"><?= $data['instansi'] ?></span>
                            </p>
                        </div>
                    </div>
                <?php } ?>
                </div>
        </div>
    </div>
</div>

                </div>

                <?php include 'assets/template/copyright.php' ?>

            </div>
        </div>
    </div>

    <?php include 'assets/template/botbar.php' ?>
    <?php include 'assets/template/dashboard.php' ?>

</body>

</html>