<?php
include "config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM news
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="card card-custom p-4">

    <h2><?= $data['title']; ?></h2>

    <p class="text-muted">
        <?= $data['author']; ?> |
        <?= $data['date']; ?>
    </p>

    <img src="assets/uploads/<?= $data['image']; ?>"
    class="img-fluid rounded mb-4">

    <p>
        <?= $data['content']; ?>
    </p>

</div>