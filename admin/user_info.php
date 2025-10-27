<?php include "inc/head.php"; ?>



<?php
require_once "classes/user_info.class.php";

$user_info = new UserInfo;

if ($_SERVER["REQUEST_METHOD"]=="POST")
{
    if(isset($_POST["update"]))
    {
        $name=$_POST["name"];
        $surname=$_POST["surname"];
        $title=$_POST["title"];
        $photo=$_POST["photo"];
        $about_text=$_POST["about_text"];

        if($user_info->update(1,$name,$surname,$title,$photo,$about_text))
        {
            header("Location:user_info.php?durum=ok");
            exit;
        }
        else
        {
            header("Location:user_info.php?durum=no");
            exit;
        }
    }

}
$user_infocek = $user_info->getAll();

?>

<div class="wrapper">

    <?php include "inc/nav.php" ?>

    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h2>Kişisel Bilgiler</h2>
                </div>
                <div class="card-body">
                    <form action="user_info.php" method="POST" class="form">
                        <div class="form-group">
                            <img style="width: 100px; height:100px" src="<?php echo $user_infocek["photo"] ?>" alt=""> <br> <br>
                            <input type="text" value="<?php echo $user_infocek["photo"] ?>" class="form-control" name="photo" placeholder="Lütfen Fotoğraf Ekleyiniz">
                        </div>
                        <div class="form-group">
                            <input type="text" value="<?php echo $user_infocek["name"] ?>" class="form-control" name="name" placeholder="Lütfen İsim Giriniz">
                        </div>
                        <div class="form-group">
                            <input type="text" value="<?php echo $user_infocek["surname"] ?>" class="form-control" name="surname" placeholder="Lütfen Soyisim Giriniz">
                        </div>
                        <div class="form-group">
                            <input type="text" value="<?php echo $user_infocek["title"] ?>" class="form-control" name="title" placeholder="Lütfen Ünvan Giriniz">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" style="resize: none;" name="about_text" id="" placeholder="Lütfen Kendiniz Hakkında Bir Açıklama Yazısı Giriniz"><?php echo $user_infocek["about_text"] ?></textarea>
                        </div>
                        <div class="form-group">
                            <button name="update" class="btn btn-primary">Güncelle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "inc/footer.php";
?>