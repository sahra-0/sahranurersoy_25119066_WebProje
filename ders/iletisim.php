<?php

$baglanti = new mysqli("localhost", "root", "", "iletisimdb");

if ($baglanti->connect_error) {
    die("Bağlantı hatası");
}
$basarili = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $adsoyad = $_POST["adsoyad"];
    $email = $_POST["email"];
    $cinsiyet = $_POST["cinsiyet"];
    $telefon = $_POST["telefon"];
    $mesaj = $_POST["mesaj"];

    $sql = "INSERT INTO mesajlar(adsoyad,email,cinsiyet,telefon,mesaj)
            VALUES('$adsoyad','$email','$cinsiyet','$telefon','$mesaj')";

    if ($baglanti->query($sql)) {
        $basarili = true;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>İletişim</title>

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:Arial;
    }

    body{
      background:#111;
      color:white;
    }

    .s-anaalan{
      width:90%;
      max-width:900px;
      margin:50px auto;
      /* Hocam burada iletişim formunu ortalamak için margin kullandım */
    }

    h1{
      text-align:center;
      color:red;
      margin-bottom:30px;
    }

    .s-formkutusu{
      background:#1c1c1c;
      padding:30px;
      border-radius:15px;
      box-shadow:0 0 20px rgba(255,0,0,0.15);
    }

    .s-satir{
      display:flex;
      gap:15px;
      margin-bottom:15px;
      flex-wrap:wrap;
      /*input alanlarının yan yana durması için flex kullandım */
    }

    input, select, textarea{
      width:100%;
      padding:12px;
      border:none;
      border-radius:10px;
      background:#2b2b2b;
      color:white;
      outline:none;
    }

    textarea{
      height:120px;
      resize:none;
    }

    .s-buton{
      width:100%;
      padding:14px;
      border:none;
      border-radius:10px;
      background:red;
      color:white;
      font-weight:bold;
      cursor:pointer;
      transition:0.3s;
    }

    .s-buton:hover{
      background:#cc0000;
    }

    .s-bilgi{
      margin-top:30px;
      text-align:center;
      color:#bbb;
      line-height:1.6;
    }

    .s-harita{
      margin-top:20px;
      border-radius:15px;
      overflow:hidden;
      /*burada haritanın köşelerini yumuşatmak için border-radius kullandım */
    }

  </style>
</head>

<body>

  <div class="s-anaalan">

    <h1>İLETİŞİM</h1>

    <div class="s-formkutusu">

      <form method="POST">

        <div class="s-satir">
          <input type="text" name="adsoyad" placeholder="Ad Soyad">
          <input type="email" name="email" placeholder="Email">
        </div>

        <div class="s-satir">
          <select name="cinsiyet">
            <option>Cinsiyet Seç</option>
            <option>Erkek</option>
            <option>Kadın</option>
            <option>Diğer</option>
          </select>

          <input type="tel" name="telefon" placeholder="Telefon Numarası">
        </div>

        <textarea name="mesaj" placeholder="Mesajını yaz..."></textarea>

        <button type="submit" name="gonder" class="s-buton">
  Gönder
</button>

<?php
if($basarili){
    echo "<p style='color:lime; text-align:center; margin-top:10px;'>
    Mesaj gönderildi!
    </p>";
}
?>

      </form>

    </div>

    <div class="s-bilgi">
      <p><b>Bize Ulaşamadınız mı?</b></p>
      <p>Sorularınızı yukarıdan gönderebilirsiniz. En kısa sürede dönüş yaparız.</p>
    </div>

   <div class="s-harita">

  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3016.136547903173!2d29.183587777233196!3d40.89081950808608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cac35c04a3bb47%3A0xffc038c3b45fd85!2sS%20Fitness%20Club%20%26%20Selim%20Akbeniz%20Fight%20Club!5e0!3m2!1str!2str!4v1779712404347!5m2!1str!2str"
    width="100%"
    height="250"
    style="border:0;"
    allowfullscreen=""
    loading="lazy">
  </iframe>

</div>

</body>
</html>