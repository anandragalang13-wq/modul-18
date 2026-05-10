<?php

if($_SESSION['level'] != 'admin'){

    echo "
    <script>
        alert('Akses ditolak');
        window.location='index.php';
    </script>
    ";

    exit;
}

?>

<?php include "config/koneksi.php";

$data = mysqli_query($conn,"
SELECT * FROM users
");
?>

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between mb-4">

        <h3>Data User</h3>

        <?php if($_SESSION['level']=='admin'){ ?>

        <a href="index.php?page=tambah_user"
        class="btn btn-primary">
            Tambah User
        </a>

        <?php } ?>

    </div>

    <table class="table table-bordered table-hover">

        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $d['username']; ?></td>

            <td><?= $d['level']; ?></td>

            <td>

                <a href="index.php?page=detail_user&id=<?= $d['id']; ?>"
                class="btn btn-info btn-sm">
                    Detail
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>