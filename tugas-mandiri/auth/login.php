<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0d6efd,#6610f2);
}

.login-card{
    width:400px;
    border:none;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

</style>

</head>
<body>

<div class="card login-card">

    <h2 class="text-center mb-4">
        LOGIN SYSTEM
    </h2>

    <form action="proses_login.php" method="POST">

        <div class="mb-3">
            <label>Username</label>

            <input type="text"
            name="username"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Password</label>

            <input type="password"
            name="password"
            class="form-control">
        </div>

        <button class="btn btn-primary w-100">
            Login
        </button>

        <a href="register.php"
class="btn btn-outline-primary w-100 mt-3">

    Register

</a>
    </form>

</div>

</body>
</html>