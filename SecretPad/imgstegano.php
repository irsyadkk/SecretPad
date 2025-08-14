<?php

//steganize
function steganize($image, $pesan) {
  global $newImage;

  //check gambar
  if(!file_exists($image))
  {
     ?>
     <center>
    <h4 style="color:red;">Gambar Tidak Ditemukan, Mohon Masukan Gambar yang berada di folder <br>
    D:\xampp\htdocs\Project_Kripto\UI !</h4>
  </center>
     <?php
     die();
  }
  
  //check tipe gambar (Harus .JPEG/.JPG)
  $imageType = exif_imagetype($image); // Detect image type.
    if ($imageType !== IMAGETYPE_JPEG) {?>
    <center>
    <h4 style="color:red;">Catatan Gagal Disembunyikan, Format Harus .jpg/.jpeg !</h4>
    </center>
        <?php die();
    }

  //convert plaintext ke biner
  $binaryMessage = '';
  for ($i = 0; $i < mb_strlen($pesan); ++$i) {
    $character = ord($pesan[$i]);
    $binaryMessage .= str_pad(decbin($character), 8, '0', STR_PAD_LEFT);
  }

  //biner tambahan untuk menandai ujung plaintext
  $binaryMessage .= '00000011';

  //load img
  $img = imagecreatefromjpeg($image);

  //ambil dimensi / x y img
  $width = imagesx($img);
  $height = imagesy($img);

  //posisi sekarang
  $messagePosition = 0;
  //gerak vertical / bawah
  for ($y = 0; $y < $height; $y++) {
    //gerak horizontal / samping
    for ($x = 0; $x < $width; $x++) {

      //kalo msg abis
      if (!isset($binaryMessage[$messagePosition])) {
        break 2;
      }

      //tarik warna posisi sekarang
      $rgb = imagecolorat($img, $x, $y);
      $colors = imagecolorsforindex($img, $rgb);
      $red = $colors['red'];
      $green = $colors['green'];
      $blue = $colors['blue'];
      $alpha = $colors['alpha'];

      //convert warna biru ke biner
      $binaryBlue = str_pad(decbin($blue), 8, '0', STR_PAD_LEFT);

      //ganti bit biru dgn bit msg
      $binaryBlue[strlen($binaryBlue) - 1] = $binaryMessage[$messagePosition];
      $newBlue = bindec($binaryBlue);

      //masukan bit biru baru ke gambar
      $newColor = imagecolorallocatealpha($img, $red, $green, $newBlue, $alpha);
      imagesetpixel($img, $x, $y, $newColor);

      //ganti posisi sekarang
      $messagePosition++;
    }
  }

  //save image
  $randomDigit = rand(1,9999);
  $newImage = $_SESSION['email'].'-secret-'.$randomDigit.'.png';
  imagepng($img, $newImage, 9);

  //destroy img setelah proses selesai
  imagedestroy($img);
}

//desteganize
function desteganize($image) {
  //check file
  if(!file_exists($image))
  {
     ?>
     <center>
    <h4 style="color:red;">Gambar Tidak Ditemukan, Mohon Masukan Gambar yang berada di folder <br>
    D:\xampp\htdocs\Project_Kripto\UI !</h4>
  </center>
     <?php
     die();
  }
  //check tipe gambar (Harus .png)
  $imageType = exif_imagetype($image); // Detect image type.
    if ($imageType !== IMAGETYPE_PNG) {?>
    <center>
    <h4 style="color:red;">Catatan Gagal Ditampilkan, Format Harus .png !</h4>
    </center>
        <?php die();
    }
    //load img
    $img = imagecreatefrompng($image);
  
    //ambil dimensi / x y img
    $width = imagesx($img);
    $height = imagesy($img);
  
    //msg dalam biner
    $binaryMessage = '';
    //tempat msg
    $binaryMessageCharacterParts = [];
  
    //gerak vertical /bawah
    for ($y = 0; $y < $height; $y++) {
      //gerak horizontal / samping
      for ($x = 0; $x < $width; $x++) {
  
        //tarik warna posisi sekarang
        $rgb = imagecolorat($img, $x, $y);
        $colors = imagecolorsforindex($img, $rgb);

        //ambil bit biru
        $blue = $colors['blue'];
  
        //conver bit biru ke biner
        $binaryBlue = decbin($blue);
  
        //tarik warna biru yang berubah
        $binaryMessageCharacterParts[] = $binaryBlue[strlen($binaryBlue) - 1];
  
        if (count($binaryMessageCharacterParts) == 8) {
          // If we have 8 parts to the message buffer we can update the message string.
          $binaryCharacter = implode('', $binaryMessageCharacterParts);
          $binaryMessageCharacterParts = [];
          if ($binaryCharacter == '00000011') {
            // If the 'end of text' character is found then stop looking for the message.
            break 2;
          }
          else {
            // Append the character we found into the message.
            $binaryMessage .= $binaryCharacter;
          }
        }
      }
    }
  
    // Convert the binary message we have found into text.
    $pesan = '';
    for ($i = 0; $i < strlen($binaryMessage); $i += 8)
    {
      $character = mb_substr($binaryMessage, $i, 8);
      $pesan .= chr(bindec($character));
    }
    ?>
    <div id=textcontainer>
        <div class="form-floating">
        <textarea class="form-control" id="floatingTextarea3" style="height: 150px;margin-bottom:5%;" readonly><?php echo $pesan?></textarea>
        <label for="floatingTextarea3">Hasil</label>
        </div>
    </div>
    <?php
  }
?>