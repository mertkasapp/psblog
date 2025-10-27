<?php include "inc/head.php"; ?>

<?php

require_once "classes/skills.class.php";

$skills = new Skills();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["add"])) {
        $skill_name = $_POST["skill_name"];
        $skill_logo = $_POST["skill_logo"];
        $skill_percent = $_POST["skill_percent"];
        if ($skills->add($skill_name, $skill_logo, $skill_percent)) {
            header("Location:skills.php?status=ok");
        } else {
            header("Location:skills.php?status=no");
        }
    }

    if (isset($_POST["update"])) {
        $id = $_POST["id"];
        $skill_name = $_POST["skill_name"];
        $skill_logo = $_POST["skill_logo"];
        $skill_percent = $_POST["skill_percent"];
        if ($skills->update($id, $skill_name, $skill_logo, $skill_percent)) {
            header("Location:skills.php?status=ok");
        } else {
            header("Location:skills.php?durum=no");
        }
    }

    if(isset($_POST["delete"]))
    {
        $id=$_POST["id"];
        if($skills->delete($id))
        {
            header("Location:skills.php?status=ok");
        }
        else{
            header("Location:skills.php?status=no");
        }
    }
}


$vericek = $skills->getAll();

?>

<div class="wrapper">

    <?php include "inc/nav.php" ?>

    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h3>Yetenekler</h3>
                </div>
                <div class="card-body">
                    <!-- Add modal -->
                    <button type="button" class="btn btn-primary m-2" data-toggle="modal" data-target="#addmodal">
                        Yeni Yetenek Ekle
                    </button>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Yetenek Adı</th>
                                <th>Yetenek Yetenek Logosu</th>
                                <th>Yetenek Yüzdesi</th>
                                <th>Güncelle</th>
                                <th>Sil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($vericek as $x) { ?>
                                <tr>
                                    <td><?php echo $x["skill_name"] ?></td>
                                    <td style="text-align: center;"><img style="widht:60px;height:60px;" src="<?php echo $x["skill_logo"] ?>" alt=""></td>
                                    <td><?php echo $x["skill_percent"] ?></td>
                                    <td> <button type="button" class="btn btn-success m-2" data-toggle="modal" data-target="#updatemodal<?php echo $x["id"] ?>">Güncelle</button></td>
                                    <td> <button type="button" class="btn btn-danger m-2" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">Sil</button></td>

                                </tr>

                                <!--Update Modal -->
                                <div class="modal fade" id="updatemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Yetenek Güncelle</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="skills.php" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["skill_name"] ?>" name="skill_name" type="text" placeholder="Yetenek Adı">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["skill_logo"] ?>" name="skill_logo" type="text" placeholder="Yetenek Logosu">
                                                    </div>
                                                    <div class="form-group">
                                                        <input class="form-control" value="<?php echo $x["skill_percent"] ?>" min="0" max="100" name="skill_percent" type="number" placeholder="Yetenek Yüzdesi">
                                                    </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update" class="btn btn-primary">Güncelle</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!--Delete Modal -->
                                <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Yetenek Güncelle</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="skills.php" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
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

<!--Add Modal -->
<div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Yetenek Ekle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="skills.php" method="post">
                    <div class="form-group">
                        <input class="form-control" name="skill_name" type="text" placeholder="Yetenek Adı">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="skill_logo" type="text" placeholder="Yetenek Logosu">
                    </div>
                    <div class="form-group">
                        <input class="form-control" min="0" max="100" name="skill_percent" type="number" placeholder="Yetenek Yüzdesi">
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