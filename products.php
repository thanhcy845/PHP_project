<?php
session_start();
require_once __DIR__ . '/model/connect.php';

// Read category and pagination
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest'; // newest | oldest
$orderBy = 'created DESC';
if ($sort === 'oldest') { $orderBy = 'created ASC'; }
$perPage = 12;
$offset = ($page - 1) * $perPage;

$categoryName = 'Tất cả sản phẩm';
if ($category === 1) $categoryName = 'Thời Trang Nam';
elseif ($category === 2) $categoryName = 'Thời Trang Nữ';
elseif ($category === 3) $categoryName = 'Sản phẩm mới';

// Build query
$where = 'status = 0';
$params = [];
$types = '';
if ($category > 0) {
    $where .= ' AND category_id = ?';
    $params[] = $category;
    $types .= 'i';
}

// Count total
$total = 0;
$sqlCount = "SELECT COUNT(*) FROM products WHERE $where";
$stmtCount = mysqli_prepare($conn, $sqlCount);
if ($types !== '') {
    mysqli_stmt_bind_param($stmtCount, $types, ...$params);
}
mysqli_stmt_execute($stmtCount);
mysqli_stmt_bind_result($stmtCount, $total);
mysqli_stmt_fetch($stmtCount);
mysqli_stmt_close($stmtCount);

// Fetch products
$sql = "SELECT id, name, image, price FROM products WHERE $where ORDER BY $orderBy LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    $bindTypes = $types . 'ii';
    $bindParams = array_merge($params, [$offset, $perPage]);
    mysqli_stmt_bind_param($stmt, $bindTypes, ...$bindParams);
} else {
    mysqli_stmt_bind_param($stmt, 'ii', $offset, $perPage);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

$totalPages = max(1, (int)ceil($total / $perPage));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($categoryName); ?> - LUCID WEAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($categoryName); ?></li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <h1 class="h4 m-0"><?php echo htmlspecialchars($categoryName); ?></h1>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-muted"><?php echo number_format($total); ?> sản phẩm</span>
            <form method="get" class="d-flex align-items-center">
                <input type="hidden" name="category" value="<?php echo $category; ?>">
                <label class="me-2 text-muted small">Sắp xếp:</label>
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="newest" <?php echo $sort==='newest'?'selected':''; ?>>Mới nhất</option>
                    <option value="oldest" <?php echo $sort==='oldest'?'selected':''; ?>>Cũ nhất</option>
                </select>
            </form>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="alert alert-info"><i class="fa-regular fa-face-smile"></i> Hiện chưa có sản phẩm phù hợp.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 product-card">
                        <a href="detail.php?id=<?php echo (int)$p['id']; ?>" class="text-decoration-none">
                            <img src="<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>" style="height: 260px; object-fit: cover;">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2"><?php echo htmlspecialchars($p['name']); ?></h5>
                            <div class="mt-auto">
                                <p class="card-text h5 mb-3"><?php echo number_format($p['price']); ?> đ</p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-grid gap-2">
                                <div class="btn-group product-card-buttons" role="group">
                                    <a href="addcart.php?id=<?php echo (int)$p['id']; ?>&buynow=true" class="btn btn-primary">
                                        <i class="fas fa-bolt"></i>
                                        <span>Mua ngay</span>
                                    </a>
                                    <a href="detail.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        <span>Xem chi tiết</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="mt-4" aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?category=<?php echo $category; ?>&sort=<?php echo urlencode($sort); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <?php include __DIR__ . '/model/footer.php'; ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
