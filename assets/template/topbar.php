<!-- Header Start -->
<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>
        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="assets/images/profile/profil.jpg" alt="" width="35" height="35" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body">
                            <?php
                            if (!isset($_SESSION['login'])) { ?>
                                <a href="#" class="btn btn-primary mx-3 mt-2 d-block" data-bs-toggle="modal" data-bs-target="#modal-login"><i class="ti ti-login me-1"></i>Login Admin</a>
                            <?php
                            } else {
                            ?>
                                <a href="proses.php?btn-logout" class="btn btn-outline-danger mx-3 mt-2 d-block"><i class="ti ti-logout me-1"></i>Log Out</a>
                            <?php } ?>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>
<!--  Header End -->

<!--Modal Login -->
<div class="modal modal-blur fade" id="modal-login" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Login Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="proses.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" placeholder="Masukkan Username" maxlength="30" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan Password" maxlength="30" required>
                    </div>
                    <button type="submit" name="btn-login" class="btn btn-primary me-1"><span>
                            <i class="ti ti-login me-1"></i><span>Login</button>
                    <a href="#" class="btn btn-outline-dark" data-bs-dismiss="modal"><span>
                            <i class="ti ti-arrow-back-up me-1"></i><span>Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>