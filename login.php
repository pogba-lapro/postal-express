<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){

        $_SESSION['admin'] = true;

        header("Location: dashboard.php");
    }
}
?>



<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<head>


<style>

body{
    background:#111;
    color:#fff;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

form{
    background:#1a1a1a;
    padding:40px;
    width:350px;
    border-radius:10px;
}

input{
    width:100%;
    padding:15px;
    margin-bottom:15px;
    border:none;
    background:#222;
    color:#fff;
}

button{
    width:100%;
    padding:15px;
    border:none;
    background:red;
    color:#fff;
    cursor:pointer;
}

</style>

</head>
<body>

<form method="POST">

<h2>Admin Login</h2>

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

</body>
</html>