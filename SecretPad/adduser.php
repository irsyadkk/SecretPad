<?php
    include 'connect.php';
    $email=$_POST['email'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    //hash dengan fungsi php, algoritma PASSWORD_DEFAULT (Base BCRYPT / Blowfish Crypt)
    $password=password_hash($password,PASSWORD_DEFAULT);
    try
    {
    //insert db
    $query=mysqli_query($connect,"insert into users values('$email','$username','$password')");
    header("location:UI/login.php");
    return;
    }
    catch(mysqli_sql_exception $e)
    {
        header("location:UI/signup.php?pesan=terdaftar");
    }
    ?>