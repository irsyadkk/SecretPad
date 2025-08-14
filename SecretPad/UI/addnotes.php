<?php
session_start();
if(empty($_SESSION['email']))
{
?>    
    <script language="JavaScript">
    window.alert("Anda Harus Login Terlebih Dahulu Untuk Mengakses Halaman Ini !");
    window.location.replace("http://localhost/Project_Kripto/UI/login.php");
    </script>
<?php
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme=dark>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Text Encoder</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
  
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#" id="marginnav"><svg  xmlns="http://www.w3.org/2000/svg"  width="30"  height="30"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-question"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 21h-9a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M19 22v.01" /><path d="M19 19a2.003 2.003 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483" /></svg>SecretPad</a>
    <a class="nav-link" href="notes.php">Catatan</a>
    <a class="nav-link" href="imagesteganize.php" style="margin-left:1%">Image Encoder</a>
    <a class="nav-link" href="file.php" style="margin-left:1%">File Encoder</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item dropdown" style="margin-left:1355%">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
             <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664z"/>
          </svg>
          </a>
          <ul class="dropdown-menu">
            <?php
            if(empty($_SESSION['email']))
            {
            ?>
            <li><a class="dropdown-item" href="signup.php">Daftar</a></li>
            <?php }
            else if($_SESSION['email'])
            {
            ?>
            <li><a class="dropdown-item"><?php echo $_SESSION['username'];?></a></li>
            <?php } ?>
            <?php 
            if(empty($_SESSION['email']))
            {}
            else if($_SESSION['email'])
            {
            ?>
            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
            <?php } ?>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav> 
    </div>      
    </div>
    <h2 style="margin-left:9%;margin-top:1%">Tambah Catatan Baru</h2>
    <div id="teks">
        <p>Catatan akan dienkripsi menggunakan super enkripsi yang berupa gabungan</p>
        <p>dari beberapa metode, metodenya sebagai berikut :</p>
        <p>1. Caesar Cipher</p>
        <p>2. Vernam Cipher</p>
        <p>3. ROT13</p>
    </div>
    <form action="../addnote.php" method="POST">
      <input type="text" style="display:none" name="email" value="<?php echo $_SESSION['email'] ?>">
    <div class="form-floating">
        <input type="text" placeholder="Judul" class="form-control" style="width:25%;margin-left:9%;margin-top:2%" name="judul" required></input>
        <label for="numberinput" style="width:25%;margin-left:9%;">Judul</label>
        </div>
    <div id="key">
        <div class="form-floating">
        <input type="number" placeholder="Caesar Key" class="form-control" id="numberinput" min="1" max="25" style="width:115%;" name="caesar" required></input>
        <label for="numberinput">Key Caesar</label>
        </div>
        <div class="form-floating">
        <input type="text" placeholder="Vernam Key" class="form-control" style="width:100%;width:100%;margin-left:25%;;" name="vernam" required></input>
        <label for="numberinput" style="width:100%;margin-left:25%;">Vernam Key</label>
        </div>
    </div>
    
    <div id="textcontainer">
        <div class="form-floating">
        <textarea class="form-control" placeholder="Tulis Pesan !" id="floatingTextarea2" style="height: 150px" name="text"></textarea>
        <label for="floatingTextarea2">Tulis Pesan !</label>
        </div>
    </div>
    <div id="encdecbtn">
        <input type="submit" class="btn btn-outline-warning" id="exampleFormControlInput1" value="Simpan" style="border-radius:20px;margin-top:20px;margin-bottom:10px;width:80%" name="encrypt">
        </div>  
    </form>
    <?php include "../encdectext.php"?>
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>    
</body>
</html>