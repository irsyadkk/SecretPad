<?php
session_start();
session_destroy();

header("location:UI/login.php?pesan=logout");
?>