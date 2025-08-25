<?php
session_start();
require_once('model/connect.php');

// Initialize cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Get women's fashion products from database
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$type = isset($_GET['type']) ? $_GET['type'] : '';
$products_per_page = 12;
$offset = ($page - 1) * $products_per_page;

// Build WHERE clause based on type filter
$where_clause = "category_id = 2 AND status = 0";
$page_title = "Thời Trang Nữ";

if (!empty($type)) {
    switch($type) {
        case 'ao':
            $where_clause .= " AND (name LIKE '%áo%' OR name LIKE '%shirt%' OR name LIKE '%blouse%')";
            $page_title = "Áo Nữ";
            break;
        case 'quan':
            $where_clause .= " AND (name LIKE '%quần%' OR name LIKE '%pant%' OR name LIKE '%jean%')";
            $page_title = "Quần Nữ";
            break;
        case 'vay':
            $where_clause .= " AND (name LIKE '%váy%' OR name LIKE '%dress%' OR name LIKE '%đầm%')";
            $page_title = "Váy Nữ";
            break;
        case 'giay':
            $where_clause .= " AND (name LIKE '%giày%' OR name LIKE '%shoe%' OR name LIKE '%sandal%')";
            $page_title = "Giày Nữ";
            break;
        case 'phukien':
            $where_clause .= " AND (name LIKE '%phụ kiện%' OR name LIKE '%trang sức%' OR name LIKE '%kính%' OR name LIKE '%mũ%' OR name LIKE '%túi%' OR name LIKE '%bag%' OR name LIKE '%handbag%')";
            $page_title = "Phụ Kiện Nữ";
            break;
    }
}

// Count total products for pagination
$count_query = "SELECT COUNT(*) as total FROM products WHERE $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_products / $products_per_page);

// Get products for current page
$query = "SELECT id, name, image, price, description FROM products 
          WHERE $where_clause 
          ORDER BY created DESC 
          LIMIT $products_per_page OFFSET $offset";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - LUCID WEAR</title>
    <meta name="description" content="Bộ sưu tập <?= strtolower($page_title) ?> thanh lịch và quyến rũ tại LUCID WEAR">
    
    <!-- Favicon -->
    <link rel="icon" href="images/logohong.png" type="image/png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thoitrangnu.css">
</head>
<body>
    <!-- Back to top button -->
    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Header -->
    <?php include("model/header.php"); ?>

    <!-- Hero Section -->
    <section class="hero-section bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3"><?= $page_title ?></h1>
                    <p class="lead mb-4">Khám phá bộ sưu tập <?= strtolower($page_title) ?> thanh lịch, quyến rũ và hiện đại. Từ váy đầm dự tiệc đến trang phục công sở, tôn lên vẻ đẹp tự nhiên của bạn.</p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-dark fs-6">Thiết kế tinh tế</span>
                        <span class="badge bg-light text-dark fs-6">Chất liệu cao cấp</span>
                        <span class="badge bg-light text-dark fs-6">Xu hướng mới nhất</span>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-female display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <main class="container my-5">
        <!-- Filter and Sort Section -->
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="section-title mb-0">Sản phẩm <?= strtolower($page_title) ?></h2>
                    <p class="text-muted mb-0">Tìm thấy <?= $total_products ?> sản phẩm</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary active" id="gridViewBtn">
                            <i class="fas fa-th"></i> Lưới
                        </button>
                        <button type="button" class="btn btn-outline-primary" id="listViewBtn">
                            <i class="fas fa-list"></i> Danh sách
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <div class="row g-4" id="productsContainer">
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 product-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <img src="<?= htmlspecialchars($product['image']) ?>"
                             class="card-img-top"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             style="height: 280px; object-fit: cover;"
                             loading="lazy">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-danger">Nữ</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                        <?php if (!empty($product['description'])): ?>
                        <p class="card-text text-muted small mb-3"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                        <?php endif; ?>
                        <div class="mt-auto">
                            <p class="card-text h5 mb-3 text-primary fw-bold"><?= number_format($product['price']) ?> đ</p>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent">
                        <div class="d-grid gap-2">
                            <div class="btn-group" role="group">
                                <a href="addcart.php?id=<?= $product['id'] ?>&buynow=true" class="btn btn-primary">
                                    <i class="fas fa-bolt"></i> Mua ngay
                                </a>
                                <a href="detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Product pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">
                        <i class="fas fa-chevron-left"></i> Trước
                    </a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">
                        Sau <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <!-- No products found -->
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag display-1 text-muted mb-3"></i>
            <h3>Không tìm thấy sản phẩm</h3>
            <p class="text-muted">Hiện tại chưa có sản phẩm thời trang nữ nào. Vui lòng quay lại sau.</p>
            <a href="index.php" class="btn btn-primary">Về trang chủ</a>
        </div>
        <?php endif; ?>
    </main>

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
    <script src="js/view-toggle.js"></script>
</body>
</html>
