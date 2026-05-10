<?php
include "config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="card card-custom p-4">

    <h3>Detail User</h3>

    <hr>

    <table class="table">

        <tr>
            <th width="200">Username</th>
            <td><?= $data['username']; ?></td>
        </tr>

        <tr>
            <th>Level</th>
            <td><?= $data['level']; ?></td>
        </tr>

    </table>

</div>