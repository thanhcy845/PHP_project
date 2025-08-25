<?php
session_start();
require_once('model/connect.php');

$search_keyword = '';
$products = [];
$total_number = 0;

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_keyword = trim($_GET['q']);

    // Dynamically build query for word boundary matching
    $words = preg_split('/\s+/', $search_keyword, -1, PREG_SPLIT_NO_EMPTY);

    if (!empty($words)) {
        $where_conditions = [];
        $relevance_params = [];
        $where_params = [];
        $param_types = '';

        // Relevance for exact phrase match
        $relevance_clause = "(CASE WHEN name REGEXP ? THEN 20 ELSE 0 END)";
        $relevance_params[] = '[[:<:]]' . mysqli_real_escape_string($conn, $search_keyword) . '[[:>:]]';
        $param_types_relevance = 's';

        // Conditions for each word for the WHERE clause
        foreach ($words as $word) {
            $where_conditions[] = "name REGEXP ?";
            $where_params[] = '[[:<:]]' . mysqli_real_escape_string($conn, $word) . '[[:>:]]';
        }
        $where_clause = implode(' AND ', $where_conditions);
        $param_types_where = str_repeat('s', count($where_params));

        $query = "
            SELECT id, name, image, price,
                   ($relevance_clause) as relevance
            FROM products
            WHERE ($where_clause) AND status = 0
            ORDER BY relevance DESC, name ASC
        ";

        $final_params = array_merge($relevance_params, $where_params);
        $final_param_types = $param_types_relevance . $param_types_where;

        if ($stmt = mysqli_prepare($conn, $query)) {
            mysqli_stmt_bind_param($stmt, $final_param_types, ...$final_params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result) {
                $total_number = mysqli_num_rows($result);
                while ($row = mysqli_fetch_assoc($result)) {
                    $products[] = $row;
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả tìm kiếm cho '<?= htmlspecialchars($search_keyword) ?>' - Lucid Wear</title>

    <!-- Favicon -->
    <link rel="icon" href="images/logohong.png" type="image/png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>

    <?php include("model/header.php"); ?>

    <main class="container my-5">
        <section class="search-results-section">
            <div class="text-center mb-5">
                <h2 class="section-title">Kết Quả Tìm Kiếm</h2>
                <?php if (!empty($search_keyword)): ?>
                    <p class="lead text-muted">
                        Tìm thấy <?= $total_number ?> sản phẩm cho từ khóa "<strong><?= htmlspecialchars($search_keyword) ?></strong>"
                    </p>
                <?php endif; ?>
            </div>

            <div class="product-grid-container">
                <div class="row g-4">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card h-100 product-card">
                                    <div class="position-relative overflow-hidden">
                                        <a href="detail.php?id=<?= $product['id'] ?>">
                                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                                 class="card-img-top"
                                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                                 style="height: 280px; object-fit: cover;"
                                                 loading="lazy">
                                        </a>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title mb-2">
                                            <a href="detail.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                                <?= htmlspecialchars($product['name']) ?>
                                            </a>
                                        </h5>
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
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-warning text-center" role="alert">
                                <h4 class="alert-heading">Không tìm thấy sản phẩm</h4>
                                <p>Rất tiếc, không có sản phẩm nào phù hợp với từ khóa tìm kiếm của bạn. Vui lòng thử lại với từ khóa khác.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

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