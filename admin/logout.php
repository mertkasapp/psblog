<?php
session_start();

// Oturumu sonlandır
session_unset(); // Oturum değişkenlerini temizle
session_destroy(); // Oturumu tamamen yok et

// Çıkış yapıldığında login sayfasına yönlendir
header("Location:login.php");
exit();
?>
