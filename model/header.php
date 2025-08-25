<?php
// Kiểm tra kết nối database trước khi sử dụng
if (!isset($conn)) {
    require_once('connect.php');
}

// Calculate total items in cart for the header
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $cart_count += $item['quantity'];
        }
    }
}
?>
<header class="sticky-top bg-white shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="index.php">LUCID WEAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Left group -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a id="homeLink" class="nav-link" href="index.php">Trang chủ</a>
                    </li>
                </ul>

                <!-- Center group: Men/Women only -->
                <ul class="navbar-nav mx-auto">
                    <!-- Dropdown Thời trang nam -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menFashionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Thời trang nam
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="menFashionDropdown">
                            <li><a class="dropdown-item" href="thoitrangnam.php">Tất cả sản phẩm nam</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="thoitrangnam.php?type=ao">
                                <i class="fas fa-tshirt me-2"></i>Áo
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnam.php?type=quan">
                                <i class="fas fa-user-tie me-2"></i>Quần
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnam.php?type=giay">
                                <i class="fas fa-shoe-prints me-2"></i>Giày
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnam.php?type=phukien">
                                <i class="fas fa-hat-cowboy me-2"></i>Phụ kiện
                            </a></li>
                        </ul>
                    </li>

                    <!-- Dropdown Thời trang nữ -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="womenFashionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Thời trang nữ
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="womenFashionDropdown">
                            <li><a class="dropdown-item" href="thoitrangnu.php">Tất cả sản phẩm nữ</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="thoitrangnu.php?type=ao">
                                <i class="fas fa-shirt me-2"></i>Áo
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnu.php?type=vay">
                                <i class="fas fa-dress me-2"></i>Váy
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnu.php?type=giay">
                                <i class="fas fa-high-heel me-2"></i>Giày
                            </a></li>
                            <li><a class="dropdown-item" href="thoitrangnu.php?type=phukien">
                                <i class="fas fa-gem me-2"></i>Phụ kiện
                            </a></li>
                        </ul>
                    </li>
                </ul>

                <!-- Right group -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a id="newArrivalsLink" class="nav-link" href="products.php?category=3">Hàng mới về</a>
                    </li>
                    <li class="nav-item ms-lg-1">
                        <a id="contactLink" class="nav-link" href="contact.php">Liên hệ</a>
                    </li>
                </ul>
                <div class="d-flex flex-column flex-lg-row align-items-center ms-auto mt-3 mt-lg-0">
                    <form class="d-flex me-3 order-1" action="search.php" method="get">
                        <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm..." aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <div class="dropdown order-3 ms-2">
                        <?php if(isset($_SESSION['username'])): ?>
                            <a href="#" class="btn account-btn position-relative d-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i>
                                <span class="account-name d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><h6 class="dropdown-header">
                                    <i class="fas fa-user me-2"></i>Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="profile.php">
                                    <i class="fas fa-user-cog me-2"></i>Tài khoản của tôi
                                </a></li>
                                <li><a class="dropdown-item" href="orders.php">
                                    <i class="fas fa-receipt me-2"></i>Đơn hàng đã đặt
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                                    <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                </a></li>
                            </ul>
                        <?php else: ?>
                            <a href="#" class="btn account-btn position-relative d-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="login.php">
                                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                                </a></li>
                                <li><a class="dropdown-item" href="register.php">
                                    <i class="fas fa-user-plus me-2"></i>Đăng ký
                                </a></li>
                            </ul>
                        <?php endif; ?>
                    </div>

<script>
// Open dropdown on hover for desktop (>=992px)
document.addEventListener('DOMContentLoaded', function () {
  const isDesktop = window.matchMedia('(min-width: 992px)');
  function bindHover() {
    document.querySelectorAll('.navbar .nav-item.dropdown').forEach(function (item) {
      const toggle = item.querySelector('[data-bs-toggle="dropdown"]');
      const menu = item.querySelector('.dropdown-menu');
      if (!toggle || !menu) return;
      // Clear existing listeners by cloning
      const newItem = item.cloneNode(true);
      item.parentNode.replaceChild(newItem, item);
    });
    document.querySelectorAll('.navbar .nav-item.dropdown').forEach(function (item) {
      const toggle = item.querySelector('[data-bs-toggle="dropdown"]');
      const menu = item.querySelector('.dropdown-menu');
      if (!toggle || !menu) return;
      let showTimeout, hideTimeout;
      item.addEventListener('mouseenter', function () {
        if (!isDesktop.matches) return;
        clearTimeout(hideTimeout);
        showTimeout = setTimeout(function(){
          item.classList.add('show');
          menu.classList.add('show');
          toggle.setAttribute('aria-expanded', 'true');
        }, 75);
      });
      item.addEventListener('mouseleave', function () {
        if (!isDesktop.matches) return;
        clearTimeout(showTimeout);
        hideTimeout = setTimeout(function(){
          item.classList.remove('show');
          menu.classList.remove('show');
          toggle.setAttribute('aria-expanded', 'false');
        }, 75);
      });
    });
  }
  bindHover();
  isDesktop.addEventListener('change', bindHover);
});
</script>
                    <a href="cart.php" class="btn btn-outline-primary ms-2 position-relative order-2">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if($cart_count > 0):
                            ?>
                                                <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cart_count ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutConfirmLabel">Xác nhận đăng xuất</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Bạn có chắc chắn muốn đăng xuất khỏi tài khoản không?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huỷ</button>
        <a href="logout.php" class="btn btn-primary">Đăng xuất</a>
      </div>
    </div>
  </div>
</div>