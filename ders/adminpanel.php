<?php

session_start();
/*Hocam burda giriş yapmayan kullanıcıların admin paneline erişmesini engelledim*/
if(!isset($_SESSION["kullanici"])){

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Admin Paneli</title>
</head>
<body style="background:black; color:white; font-family:Arial; text-align:center; padding-top:100px;">
<h1>Admin Paneline Hoşgeldin</h1>

<p>Giriş yapan kullanıcı:
<?php echo $_SESSION["kullanici"]; ?>
</p>
<a href="cikis.php" style="color:red;">Çıkış Yap</a>

</body>
</html>