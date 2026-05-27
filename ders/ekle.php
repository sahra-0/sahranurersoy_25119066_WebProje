<?php

include "baglan.php";

if(isset($_POST["gonder"])){

    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $yas = $_POST["yas"];

    $ekle = $baglanti->prepare("
        INSERT INTO `9066_fiyat_listesi`
        (ad, soyad, yas)
        VALUES
        (?, ?, ?)
    ");

    $ekle->execute([$ad, $soyad, $yas]);

    echo "Veri eklendi";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Veri Ekle</title>
</head>
<body>

<form method="POST">

    <input type="text" name="ad" placeholder="Ad">
    <br><br>

    <input type="text" name="soyad" placeholder="Soyad">
    <br><br>

    <input type="number" name="yas" placeholder="Yaş">
    <br><br>

    <button type="submit" name="gonder">
        Kaydet
    </button>

</form>

</body>
</html>