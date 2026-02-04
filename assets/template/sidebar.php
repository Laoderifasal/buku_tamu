<!-- Sidebar Start -->
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="index.php" class="text-nowrap logo-img mt-3">
                <img src="assets/images/logos/setda4.png" width="150" alt="" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Utama</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="index.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-home"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="buku_tamu.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-book-2"></i>
                        </span>
                        <span class="hide-menu">Buku Tamu</span>
                    </a>
                </li>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">MENU</span>
                </li><?php
                        if (isset($_SESSION['login'])) {
                        ?>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_pegawai.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="hide-menu">Data Pegawai</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_jabatan.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-tie"></i>
                        </span>
                        <span class="hide-menu">Data Jabatan</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_bidang.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-building-skyscraper"></i>
                        </span>
                        <span class="hide-menu">Data Bidang</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_tujuan.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-device-mobile-message"></i>
                        </span>
                        <span class="hide-menu">Data Tujuan</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_keperluan.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-list-details"></i>
                        </span>
                        <span class="hide-menu">Data Keperluan</span>
                    </a>
                </li>
                <?php } ?>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="data_tamu.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-book"></i>
                        </span>
                        <span class="hide-menu">Data Tamu</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="laporan.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-file-description"></i>
                        </span>
                        <span class="hide-menu">Laporan</span>
                    </a>
                </li>
                <?php
                if (isset($_SESSION['login'])) {
                ?>
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">EKSTRA</span>
                </li>
                <li class="sidebar-item">
                    <form>
                        <a name="btn-backup-db" type="submit" class="sidebar-link" href="proses.php?btn-backup-db"
                            aria-expanded="false">
                            <span>
                                <i class="ti ti-database-export"></i>
                            </span>
                            <span class="hide-menu">Backup Database</span>
                        </a>
                    </form>
                </li>
                <?php } ?>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
<!--  Sidebar End -->