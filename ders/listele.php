<?php

include "baglan.php";
/*hocam burada veritabanı bağlantısını çağırdım */

$veriler = $baglanti->query("SELECT * FROM `9066_fiyat_listesi`");
/* burada veritabanındaki üyeleri listelemek için sorgu yaptım */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Üye Listesi</title>

    <style>

        table{
            border-collapse: collapse;
            width: 500px;
        }
        /* burada tablo çizgileri birleşsin diye collapse kullandım */

        th, td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }

        tr:nth-child(even){
            background-color:#dddddd;
        }
        /* Hocam burada çift satırları farklı renge boyadım */

    </style>

</head>
<body>

<h2>Veri Listesi</h2>

<table>

<tr>
    <th>ID</th>
    <th>Ad</th>
    <th>Soyad</th>
    <th>Yaş</th>
</tr>

<?php

foreach($veriler as $satir){
/*burada gelen verileri tek tek ekrana bastırdım */
?>

<tr>

    <td><?php echo $satir["id"]; ?></td>

    <td><?php echo $satir["ad"]; ?></td>

    <td><?php echo $satir["soyad"]; ?></td>

    <td><?php echo $satir["yas"]; ?></td>

</tr>

<?php

}

?>

</table>

</body>
</html>