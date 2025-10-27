<?php include "inc/head.php"; ?>

<?php
require_once "classes/experience.class.php";

$deneyim = new Experience();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add"])) {
        $company_name = $_POST["company_name"];
        $position = $_POST["position"];
        $explanation = $_POST["explanation"];
        $start_date = $_POST["start_date"];
        $end_date = $_POST["end_date"];
        if ($deneyim->add($company_name, $position, $explanation, $start_date, $end_date)) {
            header("Location:experience.php?status=ok");
        } else {
            header("Location:experience.php?status=no");
        }
    }

    if(isset($_POST["update"]))
    {
        $id=$_POST["id"];
        $company_name=$_POST["company_name"];
        $position=$_POST["position"];
        $explanation=$_POST["explanation"];
        $start_date=$_POST["start_date"];
        $end_date=$_POST["end_date"];
        if($deneyim->update($id,$company_name,$position,$explanation,$start_date,$end_date))
        {
            header("Location:experience.php?status=ok");
        }
        else{
            header("Location:experience.php?status=no");
        }
    }

    if(isset($_POST["delete"]))
    {
       $id=$_POST["id"];
       if($deneyim->delete($id))
       {
        header("Location:experience.php?status=ok");
       }
       else{
        header("Location:experince.php?status=no");
       }
    }
}


$deneyimcek = $deneyim->getAll();

?>

<div class="wrapper">

    <?php include "inc/nav.php" ?>

    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h3>Deneyimler</h3>
                </div>
                <div class="card-body">
                    <!-- Ekleme Modal Butonu -->
                    <button type="button" class="btn btn-primary m-2" data-toggle="modal" data-target="#addmodal">
                        Yeni Kayıt Ekle
                    </button>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kurum İsmi</th>
                                <th>Pozisyon</th>
                                <th>Açıklama</th>
                                <th>Başlama Tarihi</th>
                                <th>Bitiş Tarihi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($deneyimcek as $x) { ?>

                                <tr>
                                    <td><?php echo $x["company_name"] ?></td>
                                    <td><?php echo $x["position"] ?></td>
                                    <td><?php echo $x["explanation"] ?></td>
                                    <td><?php echo $x["start_date"] ?></td>
                                    <td><?php echo $x["end_date"] ?></td>
                                    <td> <button type="button" class="btn btn-success m-2" data-toggle="modal" data-target="#updatemodal<?php echo $x["id"] ?>">Güncelle</button></td>
                                    <td> <button type="button" class="btn btn-danger m-2" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">Sil</button></td>
                                </tr>
                                <!-- Güncelle Modal -->
                                <div class="modal fade" id="updatemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Güncelleme Sayfası</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="experience.php" method="post">
                                                    <input name="id" type="hidden" value="<?php echo $x["id"]?>">
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["company_name"] ?>" name="company_name" type="text" placeholder="Kurum İsmi">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["position"] ?>" name="position" type="text" placeholder="Poziyon">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["explanation"] ?>" name="explanation" type="text" placeholder="Açıklama">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["start_date"] ?>" name="start_date" type="text" placeholder="Başlama Tarihi">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["end_date"] ?>" name="end_date" type="text" placeholder="Bitiş Tarihi">
                                                    </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update" class="btn btn-primary">Güncelle</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                  <!-- Sil Modal -->
                                  <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Silme İşlemi</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="experience.php" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $x["id"]?>">
                                                 Silmek İstediğinize Emin Misiniz?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="delete" class="btn btn-danger">Sil</button>
                                            </div>
                                            </form>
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


<!-- Ekleme Modal -->
<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Deneyim Ekle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="experience.php" method="post">
                    <div class="form-group">
                        <input class="form-control" name="company_name" type="text" placeholder="Kurum İsmi">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="position" type="text" placeholder="Poziyon">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="explanation" type="text" placeholder="Açıklama">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="start_date" type="text" placeholder="Başlama Tarihi">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="end_date" type="text" placeholder="Bitiş Tarihi">
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" name="add" class="btn btn-primary">Kaydet</button>
            </div>
            </form>
        </div>
    </div>
</div>


<?php
include "inc/footer.php";
?>