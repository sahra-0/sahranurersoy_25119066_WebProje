<?php

include("baglan.php");

$id = $_GET["id"];

$sil = $baglanti->prepare("DELETE FROM 9066_urunler WHERE id=?");

$sil->execute([$id]);

header("Location: admin.php");

?>