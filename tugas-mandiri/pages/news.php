<?php
include "config/koneksi.php";

$data = mysqli_query($conn,"
SELECT * FROM news
ORDER BY id DESC
");
?>

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between mb-4">

        <h3>Data News</h3>

        <?php if($_SESSION['level']=='admin'){ ?>

        <a href="index.php?page=tambah_news"
        class="btn btn-primary">
            Tambah News
        </a>

        <?php } ?>

    </div>

    <table class="table table-bordered table-hover">

        <tr>
            <th>No</th>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Date</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td>
                <img src="assets/uploads/<?= $d['image']; ?>"
                class="news-img">
            </td>

            <td><?= $d['title']; ?></td>

            <td><?= $d['author']; ?></td>

            <td><?= $d['date']; ?></td>

            <td>

                <a href="index.php?page=detail_news&id=<?= $d['id']; ?>"
                class="btn btn-info btn-sm">
                    Detail
                </a>

                <?php if($_SESSION['level']=='admin'){ ?>

                <a href="index.php?page=edit_news&id=<?= $d['id']; ?>"
                class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="index.php?page=hapus_news&id=<?= $d['id']; ?>"
                class="btn btn-danger btn-sm">
                    Delete
                </a>

                <?php } ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>