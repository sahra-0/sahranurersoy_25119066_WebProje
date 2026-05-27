<?php

require 'baglan.php';
/*Hocam burda veritabanı bağlantısını çağırdım */

$id = $_GET['id'];
/*güncellenecek ürünün id bilgisini aldım */

$sorgu = $baglanti->prepare("SELECT * FROM urunler WHERE id=?");

$sorgu->execute([$id]);

$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if($_POST){

    $urun_adi = $_POST['urun_adi'];
    /*burada formdan gelen yeni bilgileri aldım */

    $fiyat = $_POST['fiyat'];

    $guncelle = $baglanti->prepare(
        /*Hocam burada ürün bilgilerini güncellemek için update sorgusu kullandım */
        "UPDATE urunler 
        SET urun_adi=?, fiyat=? 
        WHERE id=?"
    );

    $guncelle->execute([
        $urun_adi,
        $fiyat,
        $id
    ]);

    header("Location: admin.php");
}

?>

<form method="POST">

    <input 
        type="text"
        name="urun_adi"
        value="<?php echo $urun['urun_adi']; ?>"
    >

    <br><br>

    <input 
        type="text"
        name="fiyat"
        value="<?php echo $urun['fiyat']; ?>"
    >

    <br><br>

    <button type="submit">

        Güncelle

    </button>

</form>