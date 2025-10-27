<?php include "inc/head.php"; ?>

<?php
require_once "classes/contact.class.php";

$contact=new Contact;

if($_SERVER["REQUEST_METHOD"]=="POST")
{

    if(isset($_POST["update"]))
    {
        $phone=$_POST["phone"];
        $email=$_POST["email"];
        $adress=$_POST["adress"];

        if($contact->update(1,$phone,$email,$adress))
        {
            header("Location:contact.php?status=ok");
        }
        else 
        {
            header("Location:contact.php?status=no");
        }
    }

}


$vericek=$contact->getAll();

?>

<div class="wrapper">

  <?php include "inc/nav.php" ?>

  <?php include "inc/sidebar.php" ?>

  <div class="content-wrapper">
    <div class="container">
      <div class="card">
        <div class="card-header">
            <h3>İletişim Bilgileri</h3>
        </div>
        <div class="card-body">
            <form action="contact.php" method="post">
                <div class="form-group">
                    <input name="phone" placeholder="Telefon Numarası" value="<?php echo $vericek["phone"]?>" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <input name="email" placeholder="Email" value="<?php echo $vericek["email"]?>" type="email"class="form-control">
                </div>
                <div class="form-group">
                    <input name="adress" placeholder="Adres" value="<?php echo $vericek["adress"]?>" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <button type="submit" name="update" class="btn btn-primary">Güncelle</button>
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