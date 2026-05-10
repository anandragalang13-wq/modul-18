<div class="sidebar">

    <h3>ADMIN PANEL</h3>

    <?php if($_SESSION['level'] == 'admin'){ ?>

        <a class="<?= ($page=='dashboard') ? 'active' : '' ?>"
        href="index.php?page=dashboard">
            Dashboard Admin
        </a>

        <a class="<?= ($page=='news') ? 'active' : '' ?>"
        href="index.php?page=news">
            Data News
        </a>

        <a class="<?= ($page=='users') ? 'active' : '' ?>"
        href="index.php?page=users">
            Data User
        </a>

    <?php }else{ ?>

        <a class="<?= ($page=='dashboard_user') ? 'active' : '' ?>"
        href="index.php?page=dashboard_user">
            Dashboard User
        </a>

        <a class="<?= ($page=='lihat_news') ? 'active' : '' ?>"
        href="index.php?page=lihat_news">
            Lihat News
        </a>

    <?php } ?>

    <a href="auth/logout.php">
        Logout
    </a>

</div>