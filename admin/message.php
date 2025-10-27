<?php include "inc/head.php"; ?>

<?php
require_once "classes/message.class.php";

$message = new Message;

// Arama işlemi
$search = isset($_GET['search']) ? $_GET['search'] : "";

// Sayfalama işlemi
$sayfa = isset($_GET['sayfa']) ? (int)$_GET['sayfa'] : 1;
$limit = 5;
$offset = ($sayfa - 1) * $limit;
$total_messages = $message->countMessages($search);
$total_pages = ceil($total_messages / $limit);

$messagecek = $message->getPaginatedMessages($limit, $offset, $search);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        $id = $_POST["id"];
        if ($message->delete($id)) {
            header("Location:message.php?status=ok");
        } else {
            header("Location:message.php?status=no");
        }
    }
}
?>

<div class="wrapper">
    <?php include "inc/nav.php" ?>
    <?php include "inc/sidebar.php" ?>

    <div class="content-wrapper">
        <div class="container">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Mesaj Kutusu</h3>
                    <input type="text" id="searchBox" class="form-control w-25" placeholder="Ara...">
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Gönderen Ad</th>
                                <th>Gönderen Email</th>
                                <th>Mesaj</th>
                                <th>Tarih</th>
                                <th>Sil</th>
                            </tr>
                        </thead>
                        <tbody id="messageTable">
                            <?php foreach ($messagecek as $x) { ?>
                                <tr>
                                    <td><?php echo $x["user_name"] ?></td>
                                    <td><?php echo $x["user_email"] ?></td>
                                    <td><?php echo $x["user_message"] ?></td>
                                    <td><?php echo $x["date"] ?></td>
                                    <td>
                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">
                                            Sil
                                        </button>
                                    </td>
                                </tr>
                                <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Silme İşlemi</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                Silmek istediğinize emin misiniz?
                                                <form action="message.php" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="delete" class="btn btn-danger">Sil</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </tbody>
                    </table>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                                <li class="page-item <?php if ($i == $sayfa) echo 'active'; ?>">
                                    <a class="page-link" href="message.php?sayfa=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "inc/footer.php"; ?>

<script>
    document.getElementById("searchBox").addEventListener("keyup", function() {
        let search = this.value;
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "message.php?search=" + encodeURIComponent(search), true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                let parser = new DOMParser();
                let doc = parser.parseFromString(xhr.responseText, "text/html");
                document.getElementById("messageTable").innerHTML = doc.getElementById("messageTable").innerHTML;
            }
        };
        xhr.send();
    });
</script>
