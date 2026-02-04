<?php
if (isset($_SESSION['notifberhasil'])) { ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong><?= $_SESSION['notifberhasil'] ?> data berhasil!</strong>
    <?php if (isset($_SESSION['pesan'])) {
            echo $_SESSION['pesan'];
        } ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php
    unset($_SESSION['notifberhasil']);
    unset($_SESSION['pesan']);
} else if (isset($_SESSION['notifgagal']) && isset($_SESSION['error_message'])) { ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong><?= $_SESSION['notifgagal'] ?> data gagal!</strong>
    <?= $_SESSION['error_message'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php
    unset($_SESSION['notifgagal']);
    unset($_SESSION['error_message']);
} else if(isset($_SESSION['notiflogin']) && $_SESSION['notiflogin'] != "logout"){?>
<div class="alert alert-<?php if($_SESSION['notiflogin'] == 'Berhasil'){echo "success";} else{echo "danger";}?> alert-dismissible fade show"
    role="alert">
    <strong>Login <?= $_SESSION['notiflogin'] ?>!</strong>
    <?php if($_SESSION['notiflogin'] == 'Berhasil'){echo "Selamat datang, Admin.";} else{echo "Pastikan username dan password benar.";}?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['notiflogin']);
} else if(isset($_SESSION['notiflogin']) && $_SESSION['notiflogin'] == "logout"){ ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Log Out Berhasil!</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['notiflogin']); }
?>