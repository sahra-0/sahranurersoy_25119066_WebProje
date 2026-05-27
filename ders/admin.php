<?php

session_start();
/*Hocam burda veritabanına bağlandım çünkü kullanıcı girişlerini kontrol etmek istedim*/
$baglanti = mysqli_connect("localhost","root","","webproje");
if(!$baglanti){
    die("Veritabanı bağlantı hatası");
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST["email"];
    $sifre = $_POST["password"];
    /*burda kullanıcı bilgilerini veritabanında arattım*/
    $sorgu = "SELECT * FROM kullanicilar 
    WHERE email='$email' AND sifre='$sifre'";
    $sonuc = mysqli_query($baglanti,$sorgu);
    if(mysqli_num_rows($sonuc) > 0){
        $_SESSION["kullanici"] = $email;
        header("Location: ders.html");
        exit();
    }

    else{
        $hata = "Email veya şifre yanlış";
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gym Kullanıcı Giriş</title>

  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:Arial, Helvetica, sans-serif;
    }

    body{
      height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      /* Hocam burada giriş ekranını sayfanın ortasına yerleştirdim */

      background:
      linear-gradient(rgba(0,0,0,0.7),
      rgba(0,0,0,0.7)),
      url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1200&auto=format&fit=crop');

      background-size:cover;
      background-position:center;
      /* arka plan fotoğrafı */
    }

    .s-giriskutu{
      width:370px;
      padding:40px;
      border-radius:20px;

      background:rgba(255,255,255,0.05);

      backdrop-filter:blur(10px);

      box-shadow:0 0 30px rgba(255,0,0,0.3);

      text-align:center;

      animation:fadeIn 1s ease;
    }

    @keyframes fadeIn{
      /* Hocam burda giriş kutusuna açılış animasyonu ekledim */
      from{
        opacity:0;
        transform:translateY(20px);
      }

      to{
        opacity:1;
        transform:translateY(0);
      }
    }

    .s-logoalani{
      font-size:55px;
      color:red;
      margin-bottom:10px;
    }

    .s-giriskutu h1{
      color:white;
      margin-bottom:30px;
      letter-spacing:2px;
    }

    .s-formalani{
      position:relative;
      margin-bottom:20px;
      /*burda input alanlarını daha düzenli göstermek için position kullandım */
    }

    .s-formalani input{
      width:100%;
      padding:14px 45px;
      border:none;
      border-radius:12px;
      background:#222;
      color:white;
      font-size:16px;
      outline:none;
      transition:0.3s;
    }

    .s-formalani input:focus{
      border:1px solid red;
      box-shadow:0 0 10px rgba(255,0,0,0.4);
      /*burda kullanıcı input alanına tıklayınca kırmızı efekt verdim */
    }

    .s-formalani i{
      position:absolute;
      left:15px;
      top:50%;
      transform:translateY(-50%);
      color:#aaa;
    }

    .s-sifregoster{
      position:absolute;
      right:15px;
      top:50%;
      transform:translateY(-50%);
      color:#aaa;
      cursor:pointer;
      /*burda şifre gösterme ikonunu sağ tarafa yerleştirdim */
    }

    .s-girisbuton{
      width:100%;
      padding:14px;
      border:none;
      border-radius:12px;
      background:red;
      color:white;
      font-size:16px;
      cursor:pointer;
      transition:0.3s;
      font-weight:bold;
    }

    .s-girisbuton:hover{
      background:#cc0000;
      transform:scale(1.03);
    }

  </style>
</head>
<body>

  <div class="s-giriskutu">

    <div class="s-logoalani">
      <i class="fa-solid fa-dumbbell"></i>
    </div>

    <h1>GYM KULLANICI</h1>
    <?php
if(isset($hata)){
    echo "<p style='color:red; margin-bottom:15px;'>$hata</p>";
    /*yanlış email veya şifre girildiğinde hata verecek */
}
?>

    <form action="" method="POST">
      <!-- Hocam burada kullanıcı giriş formunu oluşturdum -->

      <div class="s-formalani">

        <i class="fa-solid fa-envelope"></i>

        <input type="email"
      name="email"
      placeholder="Gmail"
      required>
      </div>


      <div class="s-formalani">

  <i class="fa-solid fa-lock"></i>

  <input type="password"
  name="password"
  placeholder="Şifre"
  id="sifre"
  required>
        <span class="s-sifregoster"
        onclick="sifreGoster()">
        <!--burda da şifre gösterme özelliği ekledim -->

          <i class="fa-solid fa-eye"></i>

        </span>

      </div>

     <button type="submit" class="s-girisbuton">
  Giriş Yap
</button>

    </form>

  </div>

  <script>

    function sifreGoster(){

  let sifre =
  document.getElementById("sifre");

  if(sifre.type === "password"){
    sifre.type = "text";
  }

  else{
    sifre.type = "password";
  }
}
  </script>

</body>
</html>