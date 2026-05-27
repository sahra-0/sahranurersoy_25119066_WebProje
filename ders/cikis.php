<?php

session_start();
/*Hocam burada oturum işlemlerini başlattım */
session_destroy();
/*burada kullanıcının oturumunu kapattım */
header("Location: giris.php");
/* burada da kullanıcıyı giriş sayfasına yönlendirdim */
?>

<?php

session_start();
session_destroy();
/*Hocam burda kullanıcı çıkış yapınca session bilgisini sildim*/
header("Location: admin.php");
exit();
?>