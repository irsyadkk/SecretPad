<?php
    function mod($a,$b)
    {
        return ($a % $b + $b) % $b;
    }

    //encrypt
    if(isset($_POST['encrypt']))
    {
        //tarik variabel
        $email=$_POST['email'];
        $judul=$_POST['judul'];
        $text=$_POST['text'];
        $caesarkey=$_POST['caesar'];
        $vernamkey=$_POST['vernam'];
        $result="";
        $newvernamkey="";
        
        //bikin vernam key baru, supaya panjang vernam key=plainteks
        if(strlen($vernamkey)<strlen($text))
        {
        $newvernamkey=str_repeat($vernamkey, ceil(strlen($text))); //repeat kunci
        $newvernamkey=substr($newvernamkey,0,strlen($text)); //potong biar length sama
        }
        else{
        //kalo vernam key lebih panjang ga bikin key baru
        $newvernamkey=$vernamkey;
        }

        //caesar
        for($i=0;$i < strlen($text);$i++)
        {
            //uppercase
            if(ctype_upper($text[$i]))
            {
                $result .= chr((ord($text[$i]) + $caesarkey - 65) % 26+65); //ord buat convert ke ascii
            }
            //lowercase
            else if(ctype_lower($text[$i]))
            {
                $result .= chr((ord($text[$i]) + $caesarkey - 97) % 26+97);
            }
            //other
            else{
                $result .= $text[$i];
            }
        }
        //reset result
        $text=$result;
        $result="";

        //vernam
        for($i=0;$i < strlen($text);$i++)
        {
            //uppercase
            if(ctype_upper($text[$i]))
            {
                $result .= chr(mod(ord($text[$i]) - 65 + ord($newvernamkey[$i]) - 65,26) +65);
            }
            //lowercase
            else if(ctype_lower($text[$i]))
            {
                $result .= chr(mod(ord($text[$i]) - 97 + ord($newvernamkey[$i]) - 97,26) +97);
            }
            //other
            else{
                $result .= $text[$i];
            }
        }
        $text=$result;
        $result="";

        //rot13
        for($i=0;$i < strlen($text);$i++)
        {
            if(ctype_upper($text[$i]))
            {
                $result .= chr((ord($text[$i]) + 13 - 65) % 26+65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr((ord($text[$i]) + 13 - 97) % 26+97);
            }
            else{
                $result .= $text[$i];
            }
        }
        //insert db
        include "connect.php";
        $query=mysqli_query($connect,"insert into notes values('$email','$judul','$result')");
    ?>
    <?php
    }

    //decrypt
    else if(isset($_POST['decrypt']))
    {
        include "connect.php";
        //tarik variabel
        $email=$_POST['email'];
        $judul=$_POST['judul'];
        $text=$_POST['text'];
        $caesarkey=$_POST['caesar'];
        $vernamkey=$_POST['vernam'];
        $result="";
        $newvernamkey="";

        //samain panjang kunci sama panjang cipertext
        if(strlen($vernamkey)<strlen($text))
        {
        $newvernamkey=str_repeat($vernamkey, ceil(strlen($text) / strlen($vernamkey)));
        $newvernamkey=substr($newvernamkey,0,strlen($text));
        }
        else{
            $newvernamkey=$vernamkey;
        }

        //rot13
        for($i=0;$i < strlen($text);$i++)
        {
            if(ctype_upper($text[$i]))
            {
                $result .= chr((ord($text[$i]) + 13 - 65) % 26+65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr((ord($text[$i]) + 13 - 97) % 26+97);
            }
            else{
                $result .= $text[$i];
            }
        }
        $text=$result;
        $result="";

        //vernam
        for($i=0;$i < strlen($text);$i++)
        {
            if(ctype_upper($text[$i]))
            {
                $result .= chr(mod((ord($text[$i]) - 65) - (ord($newvernamkey[$i]) - 65),26) +65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr(mod((ord($text[$i]) - 97) - (ord($newvernamkey[$i]) - 97),26) +97);
            }
            else{
                $result .= $text[$i];
            }
        }
        $text=$result;
        $result="";
        
        //caesar
        for($i=0;$i < strlen($text);$i++)
        {
            if(ctype_upper($text[$i]))
            {
                $result .= chr((ord($text[$i]) + (26-$caesarkey) - 65) % 26+65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr((ord($text[$i]) + (26-$caesarkey) - 97) % 26+97);
            }
            else{
                $result .= $text[$i];
            }
        }

        //validasi hasil dengan actual msg di db
        $sql = "select * from notes where email='$email' and judul='$judul'";
        $resultquery = $connect->query($sql);
        if ($resultquery->num_rows > 0) 
        {
        while($data = $resultquery->fetch_assoc()) 
        {
        //kalo sama tampilin
        if($result==$data['actual'])
        {
            ?>
        <div id=textcontainer>
        <div class="form-floating">
        <textarea class="form-control" id="floatingTextarea3" style="height: 150px;margin-bottom:1%;" value="<?php echo $result ?>" readonly><?php echo $result?></textarea>
        <label for="floatingTextarea3">Pesan !</label>
        </div>
        </div>
        <div style="display:flex">
        <form action="edit.php" method="POST" style="display:inline-block;margin-left:9%">
    <input type="hidden" name="judul" value="<?php echo $judul ?>">
    <input type="hidden" name="text" value="<?php echo $result ?>">
    <button type="submit" class="btn bbtn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
            <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
        </svg>
    </button>
    </form>
    <form action="../delete.php" method="POST">
    <input type="hidden" name="judul" value="<?php echo $judul ?>">
    <input type="hidden" name="email" value="<?php echo $email ?>">
    <button type="submit" class="btn bbtn-outline-secondary" name="delete">
    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
    </svg>
    </button>
    </form>
        </div>
    
            <?php
        }
        //kalo beda beri msg
        else
        {
            ?>
            <center>
            <h4 style="color:red;">Inputan Key Salah !</h4>
            </center>
            <?php
        }
    }
    }
    } ?>