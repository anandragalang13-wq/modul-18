<?php

session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
");

$data = mysqli_fetch_assoc($query);

if($data){

    if($password == $data['password']){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = $data['level'];

        /*
        |--------------------------------------------------------------------------
        | LOGIN BERDASARKAN LEVEL
        |--------------------------------------------------------------------------
        */

        if($data['level'] == 'admin'){

            header("Location: ../index.php?page=dashboard");

        }else{

            header("Location: ../index.php?page=dashboard_user");

        }

    }else{

        echo "
        <script>
            alert('Password salah');
            window.location='login.php';
        </script>
        ";

    }

}else{

    echo "
    <script>
        alert('Username tidak ditemukan');
        window.location='login.php';
    </script>
    ";

}
?>