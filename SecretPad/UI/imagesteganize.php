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
    <title>Image Encoder</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#" id="marginnav"><svg  xmlns="http://www.w3.org/2000/svg"  width="30"  height="30"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-question"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 21h-9a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M19 22v.01" /><path d="M19 19a2.003 2.003 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483" /></svg>SecretPad</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="nav-link" href="notes.php">Catatan</a>
<a class="nav-link" href="imagesteganize.php" style="margin-left:1%">Image Encoder</a>
<a class="nav-link" href="file.php" style="margin-left:1%">File Encoder</a>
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
    <div id="teks">
    <p style="font-weight:bold;font-size:20pt;">Image Steganography</p>
        <p>Catatan akan disembunyikan di dalam sebuah gambar,</p>
        <p>format gambar harus .jpg atau .jpeg.</p>
        <p>Keluaran gambar akan berupa .png</p>
    </div>

    <div id="stegdestegbtn">
        <a type="button" class="btn btn-secondary disabled" id="btn_steg" style="border-radius:20px;margin-top:20px;width:45%">Sembunyikan Catatan</a>
        <a type="button" href="imagedesteganize.php" class="btn btn-outline-secondary" id="btn_desteg" style="border-radius:20px;margin-top:20px;width:45%;">Tampilkan Catatan</a>
    </div>

    <form action="" method="POST">
    <div class="steganize" id="steganize">
      <div id="textcontainer">
        <div class="mb-3">
        <input class="form-control" type="file" name="imgsteg" accept="image/*" style="margin-top:4%;width:25%;" required>
        </div>
        <div id="titleforimg">
        <?php
        include "../connect.php";
        $emailskrng=$_SESSION['email'];
        $query=mysqli_query($connect,"select * from notes where email='$emailskrng'");
        if(mysqli_num_rows($query)>0)
        {while ($data=mysqli_fetch_array($query)) {
        ?>
        <div class="card note-title" data-judul="<?php echo $data['judul']; ?>" style="margin:0.5%;width:auto;border-radius:60px">
        <div class="card-body" type="button" href="">
          <center>
          <?php echo $data['judul'] ?>
          </center>
        </div>
      </div>
      <?php }
        }else
        {
          ?>
          <div class="card" style="margin-left:37%;width:auto;border-radius:30px">
        <a class="card-body" type="button" href="addnotes.php">
          <center>
          <h4 style="color:white">Kamu Tidak Punya Catatan !</h4>
          </center>
        </a>
      </div>
          <?php
        }
        ?>
        </div>
        <div class="form-floating">
        <textarea class="form-control" placeholder="Isi Catatan :" id="floatingTextarea2" style="height: 150px;margin-top:2%" name="text" readonly required></textarea>
        <label for="floatingTextarea2">Isi Catatan :</label>
        </div>
        <div id="encdecbtn">
        <input type="submit" class="btn btn-outline-warning" id="exampleFormControlInput1" value="Sembunyikan Catatan" style="border-radius:20px;margin-top:20px;margin-bottom:10px;width:100%" name="steganize">
        </div>  
      </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
    const noteTitles = document.querySelectorAll(".note-title");
    var judul;

    noteTitles.forEach(title => {
        title.addEventListener("click", function () {
            const judul = this.getAttribute("data-judul");

            // Fetch data dari server menggunakan judul
            fetch(`../get_note.php?judul=${encodeURIComponent(judul)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                    } else {
                        // Isi form dengan data yang didapat
                        document.querySelector('textarea[name="text"]').value = data.note;
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
});
      </script>
    </form>
    
    <?php
    include "../imgstegano.php";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $text = isset($_POST['text']) ? trim($_POST['text']) : '';
    if($text =="")
    {
      ?>
      <script>
        alert('Pilih Catatan Terlebih Dahulu!');
      </script>
      <?php
    }
    else{
      if(isset($_POST['steganize']))
      {
        try{
          steganize($_POST['imgsteg'],$_POST['text']);
          ?>
          <center>
          <h4 style="color:green;">Catatan Berhasil Disembunyikan !</h4>
          <img src="<?php echo $newImage; ?>" alt="gagal" width="20%">
          <br>
          <?php echo $newImage; ?>
          </center>
          
          <?php
        }catch(Exception $e)
        {
          ?>
          <center>
          <h4 style="color:red;">Catatan Gagal Disembunyikan !</h4>
          </center>
          <?php
        }  
      }
    }
  }
    ?>
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>    
</body>
</html>