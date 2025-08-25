<?php

	require_once("../model/connect.php");
	error_reporting(2);

	// Flash messages
	$flashes = [];
	// Xóa sản phẩm
	if (isset($_GET['ps'])) { $flashes[] = ['type'=>'success','msg'=>'Đã xóa sản phẩm thành công.']; }
	if (isset($_GET['pf'])) { $flashes[] = ['type'=>'danger','msg'=>'Không thể xóa sản phẩm!']; }
	// Sửa sản phẩm
	if (isset($_GET['es'])) { $flashes[] = ['type'=>'success','msg'=>'Cập nhật sản phẩm thành công.']; }
	if (isset($_GET['ef'])) { $flashes[] = ['type'=>'danger','msg'=>'Cập nhật sản phẩm thất bại.']; }

	// Thêm sản phẩm
    if (isset($_GET['addps']))
    {
        $flashes[] = ['type' => 'success', 'msg' => 'Đã thêm sản phẩm thành công.'];  
    }
    if (isset($_GET['addpf']))
    {
        $flashes[] = ['type' => 'danger', 'msg' => 'Thêm sản phẩm thất bại.'];
    }
    
    // Filters & pagination
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    $cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = isset($_GET['psize']) ? (int)$_GET['psize'] : 10;
    if (!in_array($perPage, [10,20,50])) { $perPage = 10; }
    $offset = ($page - 1) * $perPage;

    $where = [];
    if ($q !== '') {
        $safeQ = mysqli_real_escape_string($conn, $q);
        $where[] = "(p.name LIKE '%$safeQ%')";
    }
    if ($cat > 0) {
        $where[] = "p.category_id = " . $cat;
    }
    $whereSql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

    // Sorting
    $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
    $dir = strtolower(isset($_GET['dir']) ? $_GET['dir'] : 'desc');
    $dir = $dir === 'asc' ? 'ASC' : 'DESC';
    $sortMap = [
        'name' => 'p.name',
        'price' => 'p.price',
        'created' => 'p.created'
    ];
    $orderBy = 'ORDER BY p.id DESC';
    if (isset($sortMap[$sort])) { $orderBy = 'ORDER BY ' . $sortMap[$sort] . ' ' . $dir; }

    // Total count for pagination
    $countSql = "SELECT COUNT(*) AS total FROM products p LEFT JOIN categories c ON c.id = p.category_id $whereSql";
    $countRes = mysqli_query($conn, $countSql);
    $total = 0;
    if ($countRes) {
        $rowCnt = mysqli_fetch_assoc($countRes);
        $total = (int)$rowCnt['total'];
    }
    $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;

    // Categories for filter
    $categories = [];
    $catRes = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
    if ($catRes) {
        while ($r = mysqli_fetch_assoc($catRes)) { $categories[] = $r; }
    }
?>
<!-- Bootstrap 5 CSS for modern admin UI -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="product-list.css">

<!-- page content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="d-flex justify-content-between align-items-center mb-24">
                    <h1 class="page-header mb-0">Danh sách sản phẩm</h1>
                    <a class="btn btn-warning" href="product-add.php">
                        <i class="fa fa-plus"></i> Thêm sản phẩm
                    </a>
                </div>
                <?php if (!empty($flashes)): foreach ($flashes as $flash): ?>
                    <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($flash['msg']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; endif; ?>
                <!-- Filter toolbar -->
                <form class="row g-2 mb-3" method="get" action="">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="q" placeholder="Tìm theo tên sản phẩm..." value="<?php echo htmlspecialchars($q); ?>">
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="cat">
                            <option value="0">Tất cả danh mục</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo (int)$c['id']; ?>" <?php if($cat == (int)$c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <select class="form-select w-auto" name="psize">
                            <?php foreach ([10,20,50] as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php if($perPage==$opt) echo 'selected'; ?>><?php echo $opt; ?>/trang</option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Lọc</button>
                        <a href="product-list.php" class="btn btn-outline-secondary">Xóa lọc</a>
                    </div>
                </form>
            </div><!-- /.col -->

            <div class="card p-16">
            <div class="table-responsive">
            <table class="table table-hover align-middle" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th class="text-muted small">STT</th>
                        <th>
                            <?php 
                                $qsBase = $_GET; unset($qsBase['page']); $qsBase['sort']='name';
                                $qsBase['dir'] = ($sort==='name' && $dir==='ASC') ? 'desc' : 'asc';
                                $href = 'product-list.php?' . http_build_query($qsBase);
                            ?>
                            <a href="<?php echo $href; ?>" class="link-dark text-decoration-none">Tên sản phẩm <?php if($sort==='name') echo $dir==='ASC'?'▲':'▼'; ?></a>
                        </th>
                        <th>Danh mục</th>
                        <th>Hình ảnh</th>
                        <th class="text-end">
                            <?php 
                                $qsBase = $_GET; unset($qsBase['page']); $qsBase['sort']='price';
                                $qsBase['dir'] = ($sort==='price' && $dir==='ASC') ? 'desc' : 'asc';
                                $href = 'product-list.php?' . http_build_query($qsBase);
                            ?>
                            <a href="<?php echo $href; ?>" class="link-dark text-decoration-none">Giá <?php if($sort==='price') echo $dir==='ASC'?'▲':'▼'; ?></a>
                        </th>
                        <th class="text-end">
                            <?php 
                                $qsBase = $_GET; unset($qsBase['page']); $qsBase['sort']='created';
                                $qsBase['dir'] = ($sort==='created' && $dir==='ASC') ? 'desc' : 'asc';
                                $href = 'product-list.php?' . http_build_query($qsBase);
                            ?>
                            <a href="<?php echo $href; ?>" class="link-dark text-decoration-none">Ngày tạo <?php if($sort==='created') echo $dir==='ASC'?'▲':'▼'; ?></a>
                        </th>
                        <th class="text-center">Chỉnh sửa</th>
                        <th class="text-center">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
						$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id $whereSql $orderBy LIMIT $offset, $perPage";
						$result = mysqli_query($conn,$sql);

						if ($result)
						{
							$stt = 1;
							while ($row = mysqli_fetch_assoc($result))
							{
								if ($row['image'] == null || $row['image'] == '')
								{
				                	$thumbImage = "";
					        	} else {
					        	    $thumbImage = "../" . $row['image'];
					        	}
					?>
                        <tr class="odd gradeX">
                            <td class="text-muted small"><?php echo $stt++; ?></td>
                            <td class="fw-semibold"><?php echo $row['name']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['category_name'] ?: ('#'. $row['category_id']); ?></span></td>
                            <td>
                                <?php if($thumbImage): ?>
                                <img src="<?php echo $thumbImage; ?>" class="thumb-64" alt="thumb">
                                <?php endif; ?>
                            </td>
                            <td class="text-end fw-semibold text-primary"><?php echo number_format($row['price']); ?> đ</td>
                            <td class="text-end"><?php echo (int)$row['saleprice']; ?>%</td>

                            <td class="text-center">
                                <a class="btn btn-sm btn-outline-primary" href="product-edit.php?idProduct=<?php echo $row['id']; ?>"><i class="fa fa-pencil"></i></a>
                            </td>

                            <td class="text-center">
                                <a class="btn btn-sm btn-outline-danger" href="product-delete.php?idProducts=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm #<?php echo $row['id']; ?>?');"><i class="fa fa-trash-o"></i></a>
                            </td>
                        </tr>
                    <?php
							}
						}
                    ?>
                </tbody>
            </table>
            <!-- Pagination -->
            <nav aria-label="pagination" class="mt-3">
                <ul class="pagination justify-content-end">
                    <?php
                        // preserve filters in pagination links
                        $base = 'product-list.php?';
                        $qs = $_GET; // keep all current params

                        for ($p = 1; $p <= $totalPages; $p++) {
                            $qs['page'] = $p;
                            $href = $base . http_build_query($qs);
                            $active = ($p == $page) ? ' active' : '';
                            echo '<li class="page-item' . $active . '"><a class="page-link" href="' . $href . '">' . $p . '</a></li>';
                        }
                    ?>
                </ul>
            </nav>
            </div>
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div><!-- /#page-wrapper -->
<!-- Bootstrap JS for dismissible alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>