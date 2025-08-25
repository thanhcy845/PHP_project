<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm - Fashion LUCID WEAR</title>
    <meta name="description" content="Chi tiết sản phẩm thời trang LUCID WEAR - Chất lượng cao, phong cách hiện đại">
    <meta name="keywords" content="thời trang, LUCID WEAR, sản phẩm thời trang, chi tiết sản phẩm">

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
    <!-- Toast Notification -->
    <div id="toast-notification" class="toast-notification">
        <span id="toast-message"></span>
    </div>
    <!-- Modern Back to Top Button -->
    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>

    <?php
    session_start();
    require_once("model/connect.php");

    // Initialize cart count
    $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

    include 'model/header.php';

    // Get product details
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo '<div class="container mt-5"><div class="alert alert-danger">Sản phẩm không tồn tại!</div></div>';
        include 'model/footer.php';
        exit;
    }

    $product = mysqli_fetch_assoc($result);
    $product_image = !empty($product['image']) ? $product['image'] : 'images/no-image.jpg';
    ?>

    <!-- Modern Product Detail Section -->
    <main class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="product-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="products.php">Sản phẩm</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row product-detail-row">
            <!-- Product Image Gallery -->
            <div class="col-lg-6">
                <div class="product-image-gallery">
                    <div class="main-image-container">
                        <img id="mainProductImage"
                             src="<?= htmlspecialchars($product_image) ?>"
                             class="main-product-image"
                             alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>

                    <!-- Thumbnail Gallery -->
                    <div class="thumbnail-gallery">
                        <div class="thumbnail-item active">
                            <img src="<?= htmlspecialchars($product_image) ?>"
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 onclick="changeMainImage(this.src)">
                        </div>
                        <!-- Additional thumbnails would be added here if multiple images exist -->
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="col-lg-6">
                <div class="product-info-section">
                    <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>

                    <!-- Price Section -->
                    <div class="product-price-section">
                        <?php if ($product['saleprice'] > 0):
                            $sale_price = $product['price'] - ($product['price'] * $product['saleprice'] / 100);
                        ?>
                            <div class="price-container">
                                <span class="current-price"><?= number_format($sale_price) ?> đ</span>
                                <span class="original-price"><?= number_format($product['price']) ?> đ</span>
                                <span class="discount-badge">-<?= $product['saleprice'] ?>%</span>
                            </div>
                        <?php else: ?>
                            <span class="current-price"><?= number_format($product['price']) ?> đ</span>
                        <?php endif; ?>
                    </div>

                    <!-- Product Description -->
                    <?php if (!empty($product['description'])): ?>
                    <div class="product-description">
                        <p class="description-text"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Product Options -->
                    <div class="product-options">
                        <!-- Color Options -->
                        <div class="option-group">
                            <label class="option-label">Màu sắc:</label>
                            <div class="color-options">
                                <div class="color-swatch active" data-color="black" style="background-color: #000000;" title="Đen"></div>
                                <div class="color-swatch" data-color="white" style="background-color: #ffffff; border: 1px solid #ddd;" title="Trắng"></div>
                                <div class="color-swatch" data-color="blue" style="background-color: #2563eb;" title="Xanh"></div>
                                <div class="color-swatch" data-color="red" style="background-color: #ef4444;" title="Đỏ"></div>
                            </div>
                        </div>

                        <!-- Size Options -->
                        <div class="option-group">
                            <label class="option-label">Kích thước:</label>
                            <div class="size-options">
                                <button class="size-option" data-size="S">S</button>
                                <button class="size-option active" data-size="M">M</button>
                                <button class="size-option" data-size="L">L</button>
                                <button class="size-option" data-size="XL">XL</button>
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="option-group">
                            <label class="option-label">Số lượng:</label>
                            <div class="quantity-selector">
                                <button class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                <input type="number" id="quantity" value="1" min="1" max="99">
                                <button class="quantity-btn" onclick="increaseQuantity()">+</button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="product-actions">
                        <button class="btn-add-to-cart" onclick="addToCart(<?= $product['id'] ?>)">
                            <i class="fas fa-cart-plus"></i>
                            Thêm vào giỏ hàng
                        </button>
                                                <button class="btn-buy-now" onclick="buyNow(<?= $product['id'] ?>)">
                            <i class="fas fa-bolt"></i>
                            Mua ngay
                        </button>

                    </div>

                    <!-- Product Features -->
                    <div class="product-features">
                        <div class="feature-item">
                            <i class="fas fa-shipping-fast"></i>
                            <div class="feature-content">
                                <span class="feature-title">Giao hàng toàn quốc</span>
                                <span class="feature-desc">Miễn phí với đơn hàng trên 500.000đ</span>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <div class="feature-content">
                                <span class="feature-title">Thanh toán khi nhận hàng</span>
                                <span class="feature-desc">An toàn và tiện lợi</span>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-exchange-alt"></i>
                            <div class="feature-content">
                                <span class="feature-title">Đổi hàng trong 15 ngày</span>
                                <span class="feature-desc">Miễn phí đổi size và màu sắc</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="product-details-section">
            <div class="detail-tabs">
                <button class="tab-button active" onclick="showTab('description')">Mô tả chi tiết</button>
                <button class="tab-button" onclick="showTab('specifications')">Thông số</button>
                <button class="tab-button" onclick="showTab('care')">Hướng dẫn bảo quản</button>
            </div>

            <div class="tab-content">
                <div id="description" class="tab-pane active">
                    <h3>Mô tả chi tiết sản phẩm</h3>
                    <p><?= !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : 'Thông tin chi tiết sản phẩm sẽ được cập nhật sớm.' ?></p>
                </div>
                <div id="specifications" class="tab-pane">
                    <h3>Thông số kỹ thuật</h3>
                    <ul>
                        <li><strong>Chất liệu:</strong> Cotton cao cấp</li>
                        <li><strong>Xuất xứ:</strong> Việt Nam</li>
                        <li><strong>Màu sắc:</strong> Đa dạng</li>
                        <li><strong>Kích thước:</strong> S, M, L, XL</li>
                    </ul>
                </div>
                <div id="care" class="tab-pane">
                    <h3>Hướng dẫn bảo quản</h3>
                    <ul>
                        <li>Giặt ở nhiệt độ không quá 30°C</li>
                        <li>Không sử dụng chất tẩy</li>
                        <li>Phơi nơi thoáng mát, tránh ánh nắng trực tiếp</li>
                        <li>Ủi ở nhiệt độ trung bình</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php
        // Get related products from the same category
        $category_id = $product['category_id'] ?? 1;
        $related_sql = "SELECT * FROM products WHERE category_id = $category_id AND id != $product_id LIMIT 4";
        $related_result = mysqli_query($conn, $related_sql);

        if ($related_result && mysqli_num_rows($related_result) > 0):
        ?>
        <div class="related-products-section">
            <h2 class="section-title">Sản phẩm liên quan</h2>
            <div class="related-products-grid">
                <?php while ($related_product = mysqli_fetch_assoc($related_result)):
                    $related_image = !empty($related_product['image']) ? $related_product['image'] : 'images/no-image.jpg';
                ?>
                <div class="related-product-card">
                    <a href="detail.php?id=<?= $related_product['id'] ?>" class="product-link">
                        <div class="product-image">
                            <img src="<?= htmlspecialchars($related_image) ?>" alt="<?= htmlspecialchars($related_product['name']) ?>">
                        </div>
                        <div class="product-info">
                            <h4 class="product-name"><?= htmlspecialchars($related_product['name']) ?></h4>
                            <div class="product-price">
                                <?php if ($related_product['saleprice'] > 0):
                                    $related_sale_price = $related_product['price'] - ($related_product['price'] * $related_product['saleprice'] / 100);
                                ?>
                                    <span class="current-price"><?= number_format($related_sale_price) ?> đ</span>
                                    <span class="original-price"><?= number_format($related_product['price']) ?> đ</span>
                                <?php else: ?>
                                    <span class="current-price"><?= number_format($related_product['price']) ?> đ</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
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

    <!-- Product Detail JavaScript -->
    <script>
        // Image gallery functionality
        function changeMainImage(src) {
            document.getElementById('mainProductImage').src = src;

            // Update active thumbnail
            document.querySelectorAll('.thumbnail-item').forEach(item => {
                item.classList.remove('active');
            });
            event.target.parentElement.classList.add('active');
        }

        // Color selection
        document.querySelectorAll('.color-swatch').forEach(swatch => {
            swatch.addEventListener('click', function() {
                document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Size selection
        document.querySelectorAll('.size-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.size-option').forEach(o => o.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Quantity controls
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue < 99) {
                input.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        // Tab functionality
        function showTab(tabName) {
            // Hide all tab panes
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
            });

            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });

            // Show selected tab pane
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }

        // Add to cart functionality (AJAX)
        function addToCart(productId) {
            const quantity = document.getElementById('quantity').value;
            const selectedColor = document.querySelector('.color-swatch.active')?.dataset.color || 'default';
            const selectedSize = document.querySelector('.size-option.active')?.dataset.size || 'M';

            const formData = new FormData();
            formData.append('id', productId);
            formData.append('quantity', quantity);
            formData.append('color', selectedColor);
            formData.append('size', selectedSize);

            fetch('addcart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count in navbar
                    const cartBadge = document.getElementById('cart-count-badge');
                    if (cartBadge) {
                        cartBadge.textContent = data.cart_count;
                        cartBadge.style.display = data.cart_count > 0 ? 'block' : 'none';
                    }
                    // Show success notification (to be implemented)
                    showToast(data.message);
                } else {
                    // Show error notification (to be implemented)
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred.', 'error');
            });
        }

        // Toast notification functionality
        let toastTimeout;
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast-notification');
            const toastMessage = document.getElementById('toast-message');

            toastMessage.textContent = message;
            toast.className = 'toast-notification'; // Reset classes
            toast.classList.add('show');
            if (type === 'error') {
                toast.classList.add('error');
            }

            // Clear previous timeout if it exists
            if (toastTimeout) {
                clearTimeout(toastTimeout);
            }

            // Hide the toast after 3 seconds
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Buy Now functionality
        function buyNow(productId) {
            const quantity = document.getElementById('quantity').value;
            const selectedColor = document.querySelector('.color-swatch.active')?.dataset.color || 'default';
            const selectedSize = document.querySelector('.size-option.active')?.dataset.size || 'M';

            const formData = new FormData();
            formData.append('id', productId);
            formData.append('quantity', quantity);
            formData.append('color', selectedColor);
            formData.append('size', selectedSize);

            fetch('addcart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to cart page on successful addition
                    window.location.href = 'cart.php';
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred.', 'error');
            });
        }


    </script>
</body>
</html>