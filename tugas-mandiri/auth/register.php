<?php
session_start();

include "../config/koneksi.php";

if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    $cek = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Username sudah digunakan');
        </script>
        ";

    }else{

        mysqli_query($conn,"
        INSERT INTO users(username,password,level)
        VALUES('$username','$password','$level')
        ");

        echo "
        <script>
            alert('Register berhasil');
            window.location='login.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0d6efd,#6610f2);
}

.register-card{
    width:430px;
    border:none;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

</style>

</head>
<body>

<div class="card register-card">

    <h2 class="text-center mb-4">
        REGISTER
    </h2>

    <form method="POST">

        <div class="mb-3">

            <label>Username</label>

            <input type="text"
            name="username"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Password</label>

            <input type="password"
            name="password"
            class="form-control"
            required>

        </div>

        <div class="mb-4">

            <label>Level</label>

            <select name="level"
            class="form-control">

                <option value="user">
                    User
                </option>

                <option value="admin">
                    Admin
                </option>

            </select>

        </div>

        <button name="submit"
        class="btn btn-primary w-100 mb-3">

            Register

        </button>

        <a href="login.php"
        class="btn btn-outline-secondary w-100">

            Kembali Login

        </a>

    </form>

</div>

</body>
</html>