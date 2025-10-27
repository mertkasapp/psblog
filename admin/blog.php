<?php include "inc/head.php"; ?>

<?php
require_once "classes/blog.class.php";

$blogs = new Blog();
$vericek = $blogs->getAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["delete_blog"])) {
    $id = $_POST["id"];
    if ($blogs->delete($id)) {
      header("Location:blog.php?status=ok");
    } else {
      header("Location:blog.php?status=no");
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
        <div class="card-header">
          <h3>Blog Listesi</h3>
        </div>
        <div class="card-body">
          <a href="add_blog.php" class="btn btn-primary m-2">Yeni Blog Kaydı Ekle</a>
          <table id="blogTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Blog Adı</th>
                <th>Blog Açıklaması</th>
                <th>Blog Tarihi</th>
                <th>Blog Fotoğrafı</th>
                <th>Güncelle</th>
                <th>Sil</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($vericek as $x) { ?>
                <tr>
                  <td><?php echo $x["id"] ?></td>
                  <td><?php echo strlen($x["blog_name"]) > 60 ? substr($x["blog_name"], 0, 60) . "..." : $x["blog_name"]; ?></td>
                  <td><?php echo strlen($x["blog_explanation"]) > 60 ? substr($x["blog_explanation"], 0, 60) . "..." : $x["blog_explanation"]; ?></td>
                  <td><?php echo $x["blog_date"]; ?></td>
                  <td><img style="width: 100px; height: auto;" src="<?php echo $x["blog_photo"]; ?>" alt=""></td>
                  <td><a href="update_blog.php?id=<?php echo $x["id"]?>" class="btn btn-success">Güncelle</a></td>
                  <td><button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deletemodal<?php echo $x["id"] ?>">Sil</button></td>
                </tr>
                <div class="modal fade" id="deletemodal<?php echo $x["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Blog Silme</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        ID Değeri <?php echo $x["id"] ?> Olan Blog Kaydını Silmek İstediğinize Emin Misiniz?
                        <form action="blog.php" method="post">
                          <input type="hidden" name="id" value="<?php echo $x["id"] ?>">
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">İptal</button>
                            <button type="submit" name="delete_blog" class="btn btn-danger">Sil</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "inc/footer.php"; ?>

<!-- DataTables JS Kütüphaneleri -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
  $(document).ready(function () {
    $('#blogTable').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "pageLength": 10,
      "order": [[0, "desc"]], // ID'ye göre azalan sıralama
      "language": {
        "paginate": {
          "first": "İlk",
          "last": "Son",
          "next": "İleri",
          "previous": "Geri"
        },
        "search": "Arama:"
      }
    });
  });
</script>