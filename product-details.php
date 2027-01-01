<?php
include 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = new Database();
$product = $query->getById('products', $id);

if ($product) {
  $category = $query->getById('category', $product['category_id'])['category_name'] ?? 'Unknown';
  $product_images = array_column($query->select('product_images', 'image_url', 'WHERE product_id = ? ORDER BY id', [$id]), 'image_url');
} else {
  http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $product ? e($product['product_name']) . ' | Business Website' : 'Product not found | Business Website' ?></title>
  <link href="favicon.ico" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
</head>
<style>
  .product-not-found {
    min-height: 30vh;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
  }

  .product-not-found h3 {
    font-size: 24px;
    color: #dc3545;
    margin-bottom: 10px;
  }

  .product-not-found p {
    font-size: 18px;
    color: #6c757d;
  }
</style>

<body class="portfolio-details-page">

  <?php include 'includes/header.php'; ?>

  <main class="main">
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="./">Home</a></li>
            <li class="current">Product Details</li>
          </ol>
        </nav>
        <h1>Product Details</h1>
      </div>
    </div>

    <section id="portfolio-details" class="portfolio-details section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <?php if ($product): ?>
            <div class="col-lg-8">
              <div class="portfolio-details-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
                    {
                      "loop": true,
                      "speed": 600,
                      "autoplay": { "delay": 5000 },
                      "slidesPerView": "auto",
                      "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true }
                    }
                  </script>
                <div class="swiper-wrapper align-items-center">
                  <?php foreach ($product_images as $image): ?>
                    <div class="swiper-slide">
                      <img src="assets/img/product/<?= e($image) ?>" alt="<?= e($product['product_name']) ?>">
                    </div>
                  <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="portfolio-info" data-aos="fade-up" data-aos-delay="200">
                <h3>Product Information</h3>
                <ul>
                  <li><strong>Category</strong>: <?= e($category) ?></li>
                  <li><strong>Product Name</strong>: <?= e($product['product_name']) ?></li>
                  <li><strong>Price</strong>: <?= e(number_format((float) $product['price'], 0, '', ' ')) ?></li>
                </ul>
              </div>
              <div class="portfolio-description" data-aos="fade-up" data-aos-delay="300">
                <h2>Product Description</h2>
                <p><?= e($product['product_name']) ?> – <?= e($product['description']) ?></p>
              </div>
            </div>
          <?php else: ?>
            <div class="col-12 product-not-found">
              <div>
                <h3>Product not found</h3>
                <p>The product you are looking for does not exist.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>

  <!-- Scroll to top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
</body>

</html>