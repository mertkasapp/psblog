<?php
require_once "db.class.php"; 


class Login
{
    private $db; 

 
    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function authenticate($username, $password)
    {
        // Kullanıcı adını veri tabanında sorguluyorum
        $query = $this->db->prepare("SELECT * FROM user WHERE user_name = :username");
        $query->execute(["username" => $username]);
        $user_info = $query->fetch(PDO::FETCH_ASSOC); // kullanıcı adını çekip $user adlı bir değişkene attım

        // Kullanıcı bulunduysa ve şifreyi kontrol ediyorum ve o da doğruysa oturumu başlatıyorum yani session oluşturuyorum
        if ($user_info) {
            if (password_verify($password, $user_info["user_password"])) {
                // Kullanıcı bilgilerini oturum değişkenlerine kaydediyoruz
                $_SESSION["user_id"] = $user_info["user_id"];
                $_SESSION["user_name"] = $user_info["user_name"];
                return true; // Giriş başarılı
            }
        }

        return false; // ya bilgi yanlış ya da kullanıcı bulunamadı
    }

   // kullanıcı var mı yok mu kontrolü
    public function isLoggedIn()
    {
        return isset($_SESSION["user_id"]); // Oturumda user_id varsa kullanıcı giriş yapmış demektir
    }

    // çıkış yapmak için bu da zaten
    public function logout()
    {
        session_unset(); // Oturum değişkenlerini temizliyoruz
        session_destroy(); // Oturumu tamamen sonlandırıyoruz
    }
}

?>
