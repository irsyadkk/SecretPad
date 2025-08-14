<?php
    $connect = new mysqli("localhost","root","","projectkripto");
    if($connect->connect_error)
    {
        die('Maaf Koneksi Gagal'.$connect->connect_error);
    }
    ?>