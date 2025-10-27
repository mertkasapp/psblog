<?php include "inc/head.php"; ?>

<?php
require_once "classes/blog.class.php";

$blogs = new Blog();

if($_SERVER["REQUEST_METHOD"]=="POST")
{
  if(isset($_POST["blog_ekle"]))
  {
    $blog_name=$_POST["blog_name"];
    $blog_explanation=$_POST["blog_explanation"];
    $blog_photo=$_POST["blog_photo"];
    $blog_text=$_POST["blog_text"];

    if($blogs->add($blog_name,$blog_explanation,$blog_photo,$blog_text))
    {
      header("Location:blog.php?status=ok");
    }
    else{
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
            <h3>Blog Ekleme Sayfası</h3>
        </div>
        <div class="card-body">
          <form action="add_blog.php" method="post">
            <div class="form-group">
              <input class="form-control" type="text" name="blog_name" placeholder="Blog Başlığı Giriniz">
            </div>
            <div class="form-group">
              <input class="form-control" type="text" name="blog_explanation" placeholder="Blog Açıklaması Giriniz">
            </div>
            <div class="form-group">
              <input class="form-control" type="text" name="blog_photo" placeholder="Blog Fotoğrafı Ekleyiniz">
            </div>
            <div class="form-group">
              <textarea placeholder="Blog Metni Ekleyiniz" name="blog_text" id="editor"></textarea>
            </div>
            <div class="form-group">
              <button type="submit" name="blog_ekle" class="btn btn-primary">Kaydet</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "inc/footer.php"; ?>

<!-- CKEditor CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/32.0.0/classic/ckeditor.js"></script>

<script>
  ClassicEditor
    .create(document.querySelector('#editor'), {
      // CKEditor 5 için yükseklik ayarı
      height: '100px' // Editor yüksekliğini JavaScript ile buradan ayarlayabilirsiniz
    })
    .catch(error => {
      console.error(error);
    });
</script>

<style>
  /* CKEditor container yüksekliğini ayarlama */
  .ck-editor__editable {
    min-height: 200px; /* Yüksekliği buradan değiştirebilirsiniz */
  }
</style>
