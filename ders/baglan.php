<?php

$host = "localhost";
$veritabani = "webproje";
$kullanici = "root";
$sifre = "";

try {

    $baglanti = new PDO(
        "mysql:host=$host;dbname=$veritabani;charset=utf8",
        $kullanici,
        $sifre
    );

    /* Hocam burada veritabanı bağlantısını yaptım */

} catch (PDOException $hata) {

    die("Bağlantı hatası: " . $hata->getMessage());
}

?>