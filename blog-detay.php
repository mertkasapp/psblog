<?php
require_once "admin/classes/blog.class.php";

$blog = new Blog();

// URL'den gelen `id` parametresini al
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $blog_id = $_GET['id'];
    $blogdetay = $blog->getBlogById($blog_id);
    $sonBloglar = $blog->getFour(); // Son 4 blogu çekiyoruz

    // Blog verisi bulunamazsa ana sayfaya yönlendir
    if (!$blogdetay) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $blogdetay['blog_name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .blog-header { background: #212529; color: white; padding: 40px; }
        .blog-content img { width: 100%; border-radius: 10px; margin-bottom: 20px; }
        .blog-sidebar img { width: 70px; height: 70px; object-fit: cover; border-radius: 5px; }
        .blog-sidebar .list-group-item { background: none; border: none; padding: 10px 0; }
        .blog-container { padding: 60px 0; }
    </style>
</head>
<body>

    <div class="container-fluid" id="blogDetails">
        <div class="container">
            <div class="row g-0">
                <!-- Sol Taraf - Blog İçeriği -->
                <div class="col-lg-8">
                    <div class="blog-header wow fadeInUp" data-wow-delay="0.1s">
                        <p class="text-white sub-title">Blog</p>
                        <h1 class="display-6 text-white mb-0"><?php echo $blogdetay['blog_name']; ?></h1>
                    </div>
                    <div class="blog-content p-4">
                        <p class="text-muted"><i class="fa fa-calendar-alt me-2"></i><?php echo $blogdetay["blog_date"]; ?></p>
                        <img style="width: 400px; height: 400px;" src="<?php echo $blogdetay["blog_photo"]; ?>" alt="Blog Image">
                        <p class="mt-3"><?php echo nl2br($blogdetay["blog_text"]); ?></p>
                    </div>
                </div>

                <!-- Sağ Taraf - Son İçerikler -->
                <div class="col-lg-4">
    <div class="blog-sidebar p-4 border-start">
        <h4 class="mb-4">Son İçerikler</h4>
        <div class="list-group">
            <?php foreach ($sonBloglar as $blog) { ?>
                <a href="blog-detay.php?id=<?php echo $blog['id']; ?>" class="list-group-item d-flex align-items-center">
                    <img src="<?php echo $blog['blog_photo']; ?>" alt="Blog">
                    <div class="ms-3">
                        <h6 class="mb-1"><?php echo $blog['blog_name']; ?></h6>
                        <small class="text-muted"><?php echo $blog['blog_date']; ?></small>
                    </div>
                </a>
            <?php } ?>
        </div>

        <!-- Tüm Bloglar Linki -->
        <div class="mt-3 text-center">
            <a href="blog-list.php" class="btn btn-outline-primary">Tüm Bloglar</a>
        </div>
    </div>
</div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
