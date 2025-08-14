<?php
$method = 'AES-256-CBC';
$length = openssl_cipher_iv_length($method);
$iv = openssl_random_pseudo_bytes($length);

$hash_method = 'sha256';

//fungsi untuk hash
function hashKey($key){
    global $hash_key;
    global $hash_method;
    return hash_hmac($hash_method, $key, $hash_key);
}

//save file
function saveFile($dir, $content){
    $file = fopen($dir,"w");
    fwrite($file, $content);
    fclose($file);
}

//encrypt file
function encryptFile($dir, $key) {
    global $hash_key;

    //check file
    if (!file_exists($dir)) {
        ?>
        <center>
        <h4 style="color:red;">File Tidak Ditemukan,<br>
        Mohon Simpan File Di D:\xampp\htdocs\Project_Kripto\UI !</h4>
        </center>
        <?php
        return;
    }

    $chunkSize = 1024 * 1024;

    //check sign
    $fileforcheck = fopen($dir, "r");
    while (!feof($fileforcheck)) {
        $chunkforcheck = fread($fileforcheck,$chunkSize);
        if (str_starts_with($chunkforcheck, 'encrypted|')) {
            ?>
            <center>
            <h4 style="color:red;">File Sudah Terenkripsi !</h4>
            </center>
            <?php
            return;
        }
    }
    fclose($fileforcheck);

    $file = fopen($dir, "r");
    $tempFile = $dir . ".tmp";
    $output = fopen($tempFile, "w");
    if ($file == false || $output == false) {
        ?>
        <center>
        <h4 style="color:red;">Gagal Membuka File !</h4>
        </center>
        <?php
        return;
    }

    //enkripsi / chunk
    while (!feof($file)) {
        $chunk = fread($file, $chunkSize);
        $encryptedChunk = encrypt($chunk, $key);
        if ($encryptedChunk == false) {
            ?>
            <center>
            <h4 style="color:red;">File Gagal Dienkripsi !</h4>
            </center>
            <?php
            fclose($file);
            fclose($output);
            unlink($tempFile);
            return;
        }
        fwrite($output, $encryptedChunk . "\n");
    }
    fclose($file);
    fclose($output);

    //rename
    rename($tempFile, $dir);
    ?>
    <center>
    <h4 style="color:green;">File Berhasil Dienkripsi !</h4>
    </center>
    <?php
}


function encrypt($pltxt,$key){
    global $method;
    global $length;
    global $iv;

    //sign
    $sign="encrypted| ";

    //enkripsi dengan aes dan kunci yang di hash dengan HMAC-sha256
    $encrypted = openssl_encrypt(base64_encode($pltxt), $method, hashKey($key), OPENSSL_RAW_DATA, $iv);
    if ($encrypted == true){
        $ctxt = $sign.base64_encode($encrypted).'|'.base64_encode($iv);
        return $ctxt;
    } else {
        return false;
    }
}

//decrypt file
function decryptFile($dir, $key) {

    //check file
    if (!file_exists($dir)) {
        ?>
        <center>
        <h4 style="color:red;">File Tidak Ditemukan,<br>
        Mohon Simpan File Di D:\xampp\htdocs\Project_Kripto\UI !</h4>
        </center>
        <?php
        return;
    }

    $file = fopen($dir, "r");
    $tempFile = $dir . ".tmp";
    $output = fopen($tempFile, "w");
    if ($file == false || $output == false) {
        ?>
        <center>
        <h4 style="color:red;">Gagal Membuka File !</h4>
        </center>
        <?php
        return;
    }

    $chunkSize = 1024 * 1024;

    //dekripsi / chunk
    while (!feof($file)) {
        $chunk = fgets($file); // Membaca setiap baris atau chunk
        $chunk = trim($chunk); // Hapus karakter kosong
        if (!empty($chunk)) {
            $decryptedChunk = decrypt($chunk, $key); // Dekripsi potongan
            if ($decryptedChunk == false) {
                ?>
                <center>
                <h4 style="color:red;">File Gagal Didekripsi !</h4>
                </center>
                <?php
                fclose($file);
                fclose($output);
                unlink($tempFile);
                return;
            }
            fwrite($output, $decryptedChunk);
        }
    }
    fclose($file);
    fclose($output);

    //rename
    rename($tempFile, $dir);
    ?>
    <center>
    <h4 style="color:green;">File Berhasil Didekripsi !</h4>
    </center>
    <?php
}


function decrypt($ctxt,$key){
    global $method;
    global $length;
    global $iv;

    //check sign pada file
    if (!str_starts_with($ctxt, 'encrypted|')) {
        return false;
    }

    //jika ada hapus sign
    $ctxt = str_replace('encrypted| ','', $ctxt);

    //pisahkan cipertext dengan iv
    list($data, $iv) = explode('|', $ctxt);
    $iv = base64_decode($iv);

    //check valid iv
    if (strlen($iv) != openssl_cipher_iv_length($method)) {
        return false;
    }

    //dekripsi aes
    $pltxt = base64_decode(openssl_decrypt($data, $method, hashKey($key), 0, $iv));
    return $pltxt;
}

?>