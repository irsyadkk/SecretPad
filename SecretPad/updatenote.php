<?php
	include "connect.php";
    function mod($a,$b)
    {
        return ($a % $b + $b) % $b;
    }
        $tempjudul=$_POST['tempjudul'];
        $actual=$_POST['text'];
        $email=$_POST['email'];
	    $judul=$_POST['judul'];
        $text=$_POST['text'];
        $caesarkey=$_POST['caesar'];
        $vernamkey=$_POST['vernam'];
        $result="";
        $newvernamkey="";
        
        if(strlen($vernamkey)<strlen($text))
        {
        $newvernamkey=str_repeat($vernamkey, ceil(strlen($text)));
        $newvernamkey=substr($newvernamkey,0,strlen($text));
        }
        else{
        $newvernamkey=$vernamkey;
        }

        //caesar
        for($i=0;$i < strlen($text);$i++)
        {
            if(ctype_upper($text[$i]))
            {
                $result .= chr((ord($text[$i]) + $caesarkey - 65) % 26+65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr((ord($text[$i]) + $caesarkey - 97) % 26+97);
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
                $result .= chr(mod(ord($text[$i]) - 65 + ord($newvernamkey[$i]) - 65,26) +65);
            }
            else if(ctype_lower($text[$i]))
            {
                $result .= chr(mod(ord($text[$i]) - 97 + ord($newvernamkey[$i]) - 97,26) +97);
            }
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
	
	
	$query=mysqli_query($connect,"update notes set judul='$judul',note='$result',actual='$actual' where judul='$tempjudul' and email='$email'");
     if($query)
    {
      header("location:UI/notes.php");
    }
?>