<?php
    include 'connect.php';
    $judul=$_POST['judul'];
    $email=$_POST['email'];
    
    $query=mysqli_query($connect,"delete from notes where judul='$judul' and email='$email'");

    if($query)
    {
        header("location:UI/notes.php");
    }
    ?>