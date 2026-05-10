<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: auth/login.php");
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';


$admin_pages = [
    'dashboard',
    'news',
    'tambah_news',
    'edit_news',
    'hapus_news',
    'detail_news',
    'users',
    'tambah_user',
    'detail_user'
];

$user_pages = [
    'dashboard_user',
    'lihat_news',
    'detail_news'
];

if($_SESSION['level'] == 'admin'){

    if(!in_array($page, $admin_pages)){
        $page = 'dashboard';
    }

}else{

    if(!in_array($page, $user_pages)){
        $page = 'dashboard_user';
    }

}

include "templates/header.php";
include "templates/sidebar.php";
?>

<div class="main">

    <div class="content">

        <?php include "pages/$page.php"; ?>

    </div>

    <?php include "templates/footer.php"; ?>

</div>