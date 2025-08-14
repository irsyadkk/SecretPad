<?php
    session_start();
    include "connect.php";

    $email=$_POST['email'];   
    $password=$_POST['password'];

    $sql = "select * from users where email='$email'";
    $result = $connect->query($sql);
    if ($result->num_rows > 0) 
    {
    while($row = $result->fetch_assoc()) 
    {
        if(password_verify($password,$row['password']))
        {
        $_SESSION['email']=$email;
        $_SESSION['username'] = $row['username'];
        header("location:UI/notes.php?");
        }
        else
        {
        header("location:UI/login.php?pesan=gagal");
        }
    }
    }
    
    else
    {
        header("location:UI/login.php?pesan=gagal");
    }
    ?>