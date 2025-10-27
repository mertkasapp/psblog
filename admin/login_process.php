<?php
session_start(); // Oturum başlatma

require_once 'classes/login.class.php'; // Login sınıfını dahil et

// Kullanıcıdan gelen POST verileri
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login sınıfını başlat
    $login = new Login();

    // Kullanıcıyı doğrula
    if ($login->authenticate($username, $password)) {
        // Başarılı giriş, admin paneline yönlendir
        header("Location:index.php"); // Admin paneline yönlendirme
        exit();
    } else {
        // Hatalı giriş, hata mesajını session'a ekle
        $_SESSION['login_error'] = "Geçersiz kullanıcı adı veya şifre!";
        header("Location:login.php"); // Hata durumunda login sayfasına yönlendirme
        exit();
    }
} else {
    // Kullanıcı adı veya şifre boşsa, hata mesajı
    $_SESSION['login_error'] = "Kullanıcı adı ve şifre gereklidir!";
    header("Location:login.php"); // Hata durumunda login sayfasına yönlendirme
    exit();
}
?>
