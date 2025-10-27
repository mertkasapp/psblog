<?php include "inc/head.php"; ?>

<?php
require_once "classes/blog.class.php";
$blogs = new Blog();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["update_blog"])) {
        $id = $_POST["id"];
        $blog_name = $_POST["blog_name"];
        $blog_explanation = $_POST["blog_explanation"];
        $blog_photo = $_POST["blog_photo"];
        $blog_text = $_POST["blog_text"];

        if ($blogs->update($id, $blog_name, $blog_explanation,$blog_photo, $blog_text)) {
            header("Location: blog.php?status=ok");
            exit;
        } else {
            header("Location: blog.php?status=no");
            exit;
        }
    }
}

$id = $_GET["id"] ?? null;
$vericek = $id ? $blogs->get($id) : null;
?>

<div class="wrapper">
  <?php include "inc/nav.php" ?>
  <?php include "inc/sidebar.php" ?>

  <div class="content-wrapper">
    <div class="container">
      <div class="card">
        <div class="card-header">
          <h3>Blog Güncelleme Sayfası</h3>
        </div>
        <div class="card-body">
          <?php if ($vericek) { ?>
            <form action="update_blog.php" method="post">
              <input type="hidden" name="id" value="<?php echo $vericek["id"] ?>">
              <div class="form-group">
                <input class="form-control" type="text" name="blog_name" value="<?php echo $vericek["blog_name"] ?>" placeholder="Blog Başlığı">
              </div>
              <div class="form-group">
                <input class="form-control" type="text" name="blog_explanation" value="<?php echo $vericek["blog_explanation"] ?>" placeholder="Blog Açıklaması">
              </div>
              <div class="form-group">
                <input class="form-control" type="text" name="blog_photo" value="<?php echo $vericek["blog_photo"] ?>" placeholder="Fotoğraf URL">
              </div>
              <div class="form-group">
                <textarea name="blog_text" id="editor"><?php echo $vericek["blog_text"] ?></textarea>
              </div>
              <div class="form-group">
                <button type="submit" name="update_blog" class="btn btn-success">Güncelle</button>
              </div>
            </form>
          <?php } else { echo "Blog bulunamadı!"; } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "inc/footer.php"; ?>

<script src="https://cdn.ckeditor.com/ckeditor5/32.0.0/classic/ckeditor.js"></script>
<script>
  ClassicEditor
    .create(document.querySelector('#editor'))
    .catch(error => { console.error(error); });
</script>
