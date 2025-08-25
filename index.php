<?php
session_start();
require_once('model/connect.php');


// Initialize cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion LUCID WEAR - Thời trang nam nữ</title>
    <meta name="description" content="Cửa hàng thời trang LUCID WEAR - Chuyên các sản phẩm thời trang nam nữ chất lượng">
    
    <!-- Favicon -->
    <link rel="icon" href="images/logohong.png" type="image/png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
 
    <link rel="stylesheet" href="css/style.css">


</head>
<body>
  
    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>

   
    <div class="hero-banner">
        <img src="images/background.png" alt="Lucid Wear Banner">
    </div>

 
    <?php include("model/header.php"); ?>

    <main class="container my-5 main-content">
        <!-- Modern Slide Section -->
        <div class="slide-section mb-5">
            <?php include("model/slide.php"); ?>
        </div>

        <!-- Modern Banner Section -->
        <div class="banner-section mb-5">
            <?php include("model/banner.php"); ?>
        </div>

        <!-- Modern Product Categories -->
        <?php
        $categories = [
            ['id' => 3, 'name' => 'Sản phẩm mới', 'description' => 'Khám phá những xu hướng thời trang mới nhất'],
            ['id' => 1, 'name' => 'Thời Trang Nam', 'description' => 'Phong cách lịch lãm và hiện đại'],
            ['id' => 2, 'name' => 'Thời Trang Nữ', 'description' => 'Thanh lịch và quyến rũ']
        ];

        foreach ($categories as $category) {
            $products = [];
            $query = "SELECT id, name, image, price FROM products
                     WHERE category_id = {$category['id']} AND status = 0
                     ORDER BY created DESC LIMIT 4";
            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $products[] = $row;
            }

            if (!empty($products)) {
        ?>
                <section class="product-category-section <?= $category['id'] == 2 ? 'women-fashion-section' : '' ?>">
            <div class="text-center mb-5">
                <h2 class="section-title"><?= htmlspecialchars($category['name']) ?></h2>
                <p class="lead text-muted"><?= htmlspecialchars($category['description']) ?></p>
            </div>

            <div class="product-grid-container">
                <div class="row g-4">
                <?php foreach ($products as $product) { ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 product-card">
                        <div class="position-relative overflow-hidden">
                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 style="height: 280px; object-fit: cover;"
                                 loading="lazy">

                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                            <div class="mt-auto">
                                <p class="card-text h5 mb-3"><?= number_format($product['price']) ?> đ</p>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="d-grid gap-2">
                                <div class="btn-group product-card-buttons" role="group">
                                    <a href="addcart.php?id=<?= $product['id'] ?>&buynow=true" class="btn btn-primary">
                                        <i class="fas fa-bolt"></i>
                                        <span>Mua ngay</span>
                                    </a>
                                    <a href="detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        <span>Xem chi tiết</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                </div>
            </div>


        </section>
        <?php
            }
        }
        ?>
    </main>

    <!-- Modern Partner Brands Section -->
    <section class="partner-brands-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Đối Tác Thương Hiệu</h2>
                <p class="lead text-muted">Hợp tác cùng những thương hiệu thời trang hàng đầu</p>
            </div>
            <div class="partner-logos">
                <?php include("model/partner.php"); ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <?php include("model/footer.php"); ?>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/lucidwear.js"></script>
</body>
</html>