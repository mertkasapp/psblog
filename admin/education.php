<?php include "inc/head.php"; ?>

<?php
require_once "classes/education.class.php";

$edu = new Education;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["update"])) {
        $id = $_POST["id"];
        $school_name = $_POST["school_name"];
        $department = $_POST["department"];
        $edu_explanation = $_POST["edu_explanation"];
        $start_date = $_POST["start_date"];
        $end_date = $_POST["end_date"];
        if ($edu->update($id, $school_name, $department, $edu_explanation, $start_date, $end_date)) {
            header("Location:education.php?status=ok");
        } else {
            header("Location:education.php?status=no");
        }
    }

    if (isset($_POST["delete"])) {
        $id = $_POST["id"];
        if ($edu->delete($id)) {
            header("Location:education.php?status=ok");
        } else {
            header("Location:education.php?durum=no");
        }
    }

    if (isset($_POST["add"])) {
        $school_name = $_POST["school_name"];
        $department = $_POST["department"];
        $edu_explanation = $_POST["edu_explanation"];
        $start_date = $_POST["start_date"];
        $end_date = $_POST["end_date"];

        if ($edu->add($school_name, $department, $edu_explanation, $start_date, $end_date)) {
            header("Location:education.php?status=ok");
        } else {
            header("Location:education.php?status=no");
        }
    }
}
$vericek = $edu->getAll();


?>


<div class="wrapper">

    <?php include "inc/nav.php" ?>

    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h2>Eğitim Bilgileri</h2>
                </div>
                <div class="card-body">
                    <!-- Add modal -->
                    <button type="button" class="btn btn-primary m-2" data-toggle="modal" data-target="#addmodal">
                        Yeni Eğitim Kaydı Ekle
                    </button>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Okul Adı</th>
                                <th>Bölümü</th>
                                <th>Açıklaması</th>
                                <th>Başlama Tarihi</th>
                                <th>Bitiş Tarihi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($vericek as $x) { ?>
                                <tr>
                                    <td><?php echo $x["school_name"] ?></td>
                                    <td><?php echo $x["department"] ?></td>
                                    <td><?php echo $x["edu_explanation"] ?></td>
                                    <td><?php echo $x["start_date"] ?></td>
                                    <td><?php echo $x["end_date"] ?></td>
                                    <td><button type="button" class="btn btn-success" data-toggle="modal" data-target="#updatemodal<?php echo $x["id"] ?>">Güncelle</button></td>
                                    <td><button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">Sil</button></td>
                                </tr>


                                <!--Güncelleme Modal -->
                                <div class="modal fade" id="updatemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Eğitim Bilgilerini Güncelle</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="education.php" method="post">
                                                    <input name="id" type="hidden" value="<?php echo $x["id"] ?>">
                                                    <div class="form-group">
                                                        <input name="school_name" value="<?php echo $x["school_name"] ?>" type="text" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <input name="department" value="<?php echo $x["department"] ?>" type="text" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <input name="edu_explanation" value="<?php echo $x["edu_explanation"] ?>" type="text" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <input name="start_date" value="<?php echo $x["start_date"] ?>" type="text" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <input name="end_date" value="<?php echo $x["end_date"] ?>" type="text" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <button name="update" type="submit" class="btn btn-primary">Güncelle</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!--Silme Modal -->
                                <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Kayıt Sil</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="education.php" method="post">
                                                    <div class="form-group">
                                                        Bu Kayıdı Silmek İstediğine Emin Misin?
                                                        <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Vazgeç</button>
                                                        <button name="delete" type="submit" class="btn btn-danger">Sil</button>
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



<!-- Modal -->
<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Eğitim Kaydı Ekle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="education.php" method="post">
                    <div class="form-group">
                        <input class="form-control" name="school_name" type="text" placeholder="Okul Adı">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="department" type="text" placeholder="Bölüm">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="edu_explanation" type="text" placeholder="Açıklama">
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