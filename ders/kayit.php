<?php
session_start();
include "baglan.php";
if($_POST){
$adsoyad = $_POST["adsoyad"];
$cinsiyet = $_POST["cinsiyet"];
$email = $_POST["email"];
$sifre = $_POST["sifre"];
/*Hocam burada formdan gelen verileri aldım*/
$ekle = $baglanti->prepare("INSERT INTO kullanicilar(adsoyad,cinsiyet,email,sifre) VALUES(?,?,?,?)");

$ekle->execute([$adsoyad,$cinsiyet,$email,$sifre]);
$_SESSION["kullanici"] = $email;
/*verileri veritabanına gönderdim */

header("Location: ders.html");
exit();
$mesaj = "Kayıt başarılı! Ana sayfaya yönlendiriliyorsunuz...";
/*burada kullanıcı kayıt olduktan sonra ana sayfaya yönlendirme yaptım */
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kayıt Ol</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#111;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.s-kayitkutu{
    width:400px;
    background:#1c1c1c;
    padding:40px;
    border-radius:20px;
    box-shadow:0 0 25px rgba(255,0,0,0.2);
    /* Hocam burada kayıt kutusunun daha modern görünmesini istedim */
}

.s-kayitkutu h1{
    text-align:center;
    margin-bottom:30px;
    color:red;
    font-size:38px;
}

.s-girisalan{
    width:100%;
    margin-bottom:20px;
}

.s-girisalan input{
    width:100%;
    padding:15px;
    border:none;
    outline:none;
    border-radius:10px;
    background:#2b2b2b;
    color:white;
    font-size:15px;
    /*input alanlarının daha okunabilir olması için padding verdim */
}

.s-girisalan input:focus{
    border:1px solid red;
}

.s-cinsiyetalan{
    margin-bottom:20px;
    display:flex;
    gap:20px;
    font-size:15px;
}

.s-cinsiyetalan label{
    cursor:pointer;
}

.s-kayitbuton{
    width:100%;
    padding:15px;
    border:none;
    border-radius:10px;
    background:red;
    color:white;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.s-kayitbuton:hover{
    background:#cc0000;
    transform:scale(1.03);
}

.s-baglanti{
    text-align:center;
    margin-top:20px;
}

.s-baglanti a{
    color:#bbb;
    text-decoration:none;
    font-size:14px;
}

.s-baglanti a:hover{
    color:red;
}

.s-basarili{
    background:green;
    padding:12px;
    border-radius:10px;
    text-align:center;
    margin-bottom:20px;
    /* Hocam burada başarılı mesajının güzel gözükmesi için yeşil renk kullandım */
}

</style>
</head>

<body>
<div class="s-kayitkutu">

<h1>KAYIT OL</h1>

<?php
if(isset($mesaj)){
    echo "<div class='s-basarili'>$mesaj</div>";
}
?>

<form method="POST">

<div class="s-girisalan">
<input type="text" name="adsoyad" placeholder="Ad Soyad" required>
</div>

<div class="s-cinsiyetalan">
<label>
<input type="radio" value="Kadın" name="cinsiyet" required>
Kadın
</label>

<label>
<input type="radio" value="Erkek" name="cinsiyet">
Erkek
</label>
</div>

<div class="s-girisalan">
<input type="email" name="email" placeholder="E-Posta" required>
</div>

<div class="s-girisalan">
<input type="password" name="sifre" placeholder="Şifre" required>
</div>

<input type="submit" value="Hesap Oluştur" class="s-kayitbuton">

<div class="s-baglanti">
<a href="#">Şifremi Unuttum</a>
</div>

</form>

</div>

</body>
</html>