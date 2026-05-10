<?php
include "config/koneksi.php";

$data = mysqli_query($conn,"
SELECT * FROM news
ORDER BY id DESC
");
?>

<div class="card card-custom p-4">

    <h3 class="mb-4">
        Daftar News
    </h3>

    <div class="row">

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

        <div class="col-md-4 mb-4">

            <div class="card h-100 shadow-sm">

                <img src="assets/uploads/<?= $d['image']; ?>"
                style="height:220px; object-fit:cover;">

                <div class="card-body">

                    <h5>
                        <?= $d['title']; ?>
                    </h5>

                    <p class="text-muted">
                        <?= $d['author']; ?>
                    </p>

                    <a href="index.php?page=detail_news&id=<?= $d['id']; ?>"
                    class="btn btn-primary btn-sm">
                        Detail
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>