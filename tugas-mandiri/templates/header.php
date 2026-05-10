<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    display:flex;
    background:#f4f6f9;
}

.sidebar{
    width:250px;
    background:#212529;
    min-height:100vh;
    position:fixed;
}

.sidebar h3{
    color:white;
    text-align:center;
    padding:20px 0;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#0d6efd;
}

.active{
    background:#0d6efd;
}

.main{
    margin-left:250px;
    width:100%;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

.content{
    flex:1;
    padding:25px;
}

.footer{
    background:white;
    padding:15px;
    text-align:center;
    border-top:1px solid #ddd;
}

.card-custom{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.news-img{
    width:100px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

</style>

</head>
<body></body>