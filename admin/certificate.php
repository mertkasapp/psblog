<?php include "inc/head.php"; ?>

<?php
require_once "classes/certificate.class.php";
?>

<?php
$certificate = new Certificate();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["kaydet"])) {
        $certificate_name = $_POST["certificate_name"];
        $organisation = $_POST["organisation"];
        $certificate_photo = $_POST["certificate_photo"];
        $date = $_POST["date"];
        if ($certificate->add($certificate_name, $organisation, $certificate_photo, $date)) {
            header("Location:certificate.php?status=ok");
        } else {
            header("Location:certificate.php?status=no");
        }
    }

    if (isset($_POST["guncelle"])) {
        $id = $_POST["id"];
        $certificate_name = $_POST["certificate_name"];
        $organisation = $_POST["organisation"];
        $certificate_photo = $_POST["certificate_photo"];
        $date = $_POST["date"];
        if ($certificate->update($id, $certificate_name, $organisation, $certificate_photo, $date)) {
            header("Location:certificate.php?status=ok");
        } else {
            header("Location:certificate.php?status=no");
        }
    }
    if (isset($_POST["delete"])) {
        $id = $_POST["id"];
        if ($certificate->delete($id)) {
            header("Location:certificate.php?status=ok");
        } else {
            header("Location:certificate.php?status=no");
        }
    }
}


$vericek = $certificate->getAll();

?>

<div class="wrapper">

    <?php include "inc/nav.php" ?>

    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h3>Sertifika Bilgileri</h3>
                </div>
                <div class="card-body">
                    <!-- Ekle trigger modal -->
                    <button type="button" class="btn btn-primary m-2" data-toggle="modal" data-target="#addmodal">
                        Yeni Kayıt Ekle
                    </button>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sertifika Adı</th>
                                <th>Verildiği Yer</th>
                                <th>Sertifika Görseli</th>
                                <th>Veriliş Tarihi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($vericek as $x) { ?>
                                <tr style="text-align: center;">
                                    <td><?php echo $x["certificate_name"] ?></td>
                                    <td><?php echo $x["organisation"] ?></td>
                                    <td><img style="width: 110px;height:auto" src="<?php echo $x["certificate_photo"] ?>" alt=""></td>
                                    <td><?php echo $x["date"] ?></td>
                                    <td> <button type="button" class="btn btn-success" data-toggle="modal" data-target="#updatemodal<?php echo $x["id"] ?>">
                                            Güncelle
                                        </button></td>
                                    <td> <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">
                                            Sil
                                        </button></td>
                                </tr>
                                <!-- Sertifika Güncelle Modal -->
                                <div class="modal fade" id="updatemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Sertifika Güncelle</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="certificate.php" method="post" class="form">
                                                    <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["certificate_name"] ?>" name="certificate_name" type="text" placeholder="Sertifika Adı Giriniz">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["organisation"] ?>" name="organisation" type="text" placeholder="Sertifikayı Veren Kurumu Giriniz">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["certificate_photo"] ?>" name="certificate_photo" type="text" placeholder="Sertifika Görselini Giriniz">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["date"] ?>" name="date" type="text" placeholder="Sertifika Veriliş Tarihini Giriniz">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" name="guncelle" class="btn btn-primary">Güncelle</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sertifika Güncelle Modal -->
                                <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Sertifika Güncelle</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="certificate.php" method="post" class="form">
                                                    <div class="form-group">
                                                        <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                                                        <?php echo $x["certificate_name"] ?> Sertifikasını Silmek İstediğinize Emin Misiniz?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" name="delete" class="btn btn-danger">Sil</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Sertifika Ekle Modal -->
<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sertifika Kaydı Ekle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="certificate.php" method="post" class="form">
                    <div class="form-group">
                        <input class="form-control" name="certificate_name" type="text" placeholder="Sertifika Adı Giriniz">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="organisation" type="text" placeholder="Sertifikayı Veren Kurumu Giriniz">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="certificate_photo" type="text" placeholder="Sertifika Görselini Giriniz">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="date" type="text" placeholder="Sertifika Veriliş Tarihini Giriniz">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="kaydet" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include "inc/footer.php";
?>