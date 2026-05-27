<?php

include "baglan.php";

if($_POST){

    $adsoyad = $_POST["adsoyad"];

    $email = $_POST["email"];

    $soru = $_POST["soru"];

    $ekle = $baglanti->prepare("INSERT INTO 9066_sorular(adsoyad,email,soru) VALUES(?,?,?)");

    /*Hocam burada kullanıcıdan gelen soruları veritabanına kaydettim*/
    
    $ekle->execute([$adsoyad,$email,$soru]);
    echo "Sorunuz gönderildi!";

}

?>