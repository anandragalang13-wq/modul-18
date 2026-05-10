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

if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    mysqli_query($conn,"
    INSERT INTO users(username,password,level)
    VALUES('$username','$password','$level')
    ");

    echo "
    <script>
        alert('User berhasil ditambahkan');
        window.location='index.php?page=users';
    </script>
    ";
}
?>

<div class="card card-custom p-4">

    <h3>Tambah User</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>

            <input type="text"
            name="username"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Password</label>

            <input type="text"
            name="password"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Level</label>

            <select name="level"
            class="form-control">

                <option value="admin">
                    Admin
                </option>

                <option value="user">
                    User
                </option>

            </select>
        </div>

        <button name="submit"
        class="btn btn-primary">
            Simpan
        </button>

    </form>

</div>