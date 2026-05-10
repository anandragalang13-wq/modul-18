<?php
include "config/koneksi.php";

$totalNews = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM news"));
$totalUsers = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
?>

<div class="row">

    <div class="col-md-6 mb-4">

        <div class="card card-custom p-4 bg-primary text-white">

            <h4>Total News</h4>

            <h1><?= $totalNews; ?></h1>

        </div>

    </div>

    <div class="col-md-6 mb-4">

        <div class="card card-custom p-4 bg-success text-white">

            <h4>Total User</h4>

            <h1><?= $totalUsers; ?></h1>

        </div>

    </div>

</div>

<div class="card card-custom p-4">

    <h3>
        Selamat Datang Admin,
        <?= $_SESSION['username']; ?>
    </h3>

    <p>
        Anda login sebagai ADMIN.
    </p>

</div>