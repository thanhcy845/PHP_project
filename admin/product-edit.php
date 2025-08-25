<?php

    require_once("../model/connect.php");
    error_reporting(2);

    // Flash for edit status (Bootstrap alert will be rendered below)
    $flash = null;
    if (isset($_GET['idProduct'])) {
        if (isset($_GET['es'])) { $flash = ['type'=>'success','msg'=>'Cập nhật sản phẩm thành công.']; }
        if (isset($_GET['ef'])) { $flash = ['type'=>'danger','msg'=>'Cập nhật sản phẩm thất bại!']; }
    }


	if (isset($_GET['idProduct']))
	{
	    $idProduct = $_GET['idProduct'];
	    $sql = "SELECT * FROM products WHERE id  = " . $idProduct;
	    $result = mysqli_query($conn,$sql);
?>
<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="edit-product.css">


    <!-- Page Content -->
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 d-flex justify-content-between align-items-center mb-3">
                    <h1 class="page-header mb-0">Chỉnh sửa sản phẩm</h1>
                    <a href="product-list.php" class="btn btn-outline-secondary">Quay lại danh sách</a>
                </div>
                <!-- /.col-lg-12 -->

                <div class="col-lg-8">
                    <?php if ($flash): ?>
                        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($flash['msg']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php
                        if ($result)
                        {
                            while ($row = mysqli_fetch_assoc($result))
                            {
                                $thumImage = "../" . $row['image'];
                    ?>
                                <div class="card p-3 p-md-4 mb-4">
                                <?php $qsKeep = $_GET; unset($qsKeep['idProduct'], $qsKeep['es'], $qsKeep['ef']); $qsStr = http_build_query($qsKeep); ?>
                                <form action="productedit-back.php?idProduct=<?php echo $row['id']; ?><?php echo $qsStr ? ('&'. $qsStr) : ''; ?>" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Tên sản phẩm</label>
                                        <input type="text" class="form-control" name="txtName" value="<?php echo $row['name'] ?>" required>
                                    </div>
                                    <!-- //Tên sản phẩm -->

                                    <div class="mb-3">
                                        <label class="form-label">Danh mục sản phẩm</label>
                                        <select class="form-select" name="category">
                                            <?php
                                                $idCategory = $row['category_id'];
                                                $sqlCategory = "SELECT * FROM categories WHERE id = $idCategory";
                                                $resCategory = mysqli_query($conn,$sqlCategory);
                                                while ($rowCa = mysqli_fetch_assoc($resCategory))
                                                {
                                            ?>
                                                <option value= "<?php echo $rowCa['id']; ?>"><?php echo $rowCa['name']; ?></option>

                                            <?php
                                                }

                                                $sqlCate = "SELECT * FROM categories";
                                                $resCate = mysqli_query($conn,$sqlCate);
                                                while ($rowCate = mysqli_fetch_assoc($resCate))
                                                {
                                            ?>
                                                <option value= "<?php echo $rowCate['id']; ?>"><?php echo $rowCate['name']; ?></option>
                                            <?php
                                                		}
                                            ?>
                                        </select>
                                    </div>
                                    <!-- //Danh mục sản phẩm -->

                                     <div class="mb-3">
                                        <label class="form-label">Chọn hình ảnh sản phẩm</label>
                                        <input class="form-control" type="file" name="FileImage" accept="image/*">
                                        <input type="hidden" name="image" value="<?php echo $row['image']; ?>">
                                        <div class="mt-2">
                                            <img src ="<?php echo $thumImage ?>" class="rounded" style="width:150px;height:150px;object-fit:cover" alt="thumb">
                                        </div>
                                    </div>
                                    <!-- //Hình ảnh sản phẩm -->

                                    <div class="mb-3">
                                        <label class="form-label">Mô tả sản phẩm</label>
                                        <textarea class="form-control" rows="3" name="txtDescript" placeholder="Mô tả ngắn gọn về sản phẩm"><?php echo $row['description']; ?></textarea>
                                    </div>
                                    <!-- //Mô tả sản phẩm -->

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="mb-0">
                                                <label class="form-label">Giá sản phẩm</label>
                                                <input type ="number"  class="form-control" name="txtPrice" value="<?php echo $row['price']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-0">
                                                <label class="form-label">Phần trăm giảm (nếu có)</label>
                                                <input type = "number" class="form-control" name="txtSalePrice" value="<?php echo $row['saleprice']; ?>" min="0" max="50">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- //Giá sản phẩm -->

                                    <div class="mt-3">
                                        <label class="form-label">Số lượng sản phẩm</label>
                                        <input type="number" class="form-control" name="txtNumber" value="<?php echo $row['quantity']; ?>">
                                    </div>
                                    <!-- //Số lượng sản phẩm -->

                                    <div class="mt-3">
                                        <label class="form-label">Nhập từ cho khách hàng tìm kiếm</label>
                                        <input class="form-control" name="txtKeyword" value="<?php echo $row['keyword']; ?>">
                                    </div>
                                    <!-- //keyword search sản phẩm -->

                                    <div class ="mt-3">
                                        <label class="form-label">Tình trạng sản phẩm</label>
                                        <?php
                                            // status = 0 còn hàng, 1 hết hàng
                                            if ($row['status'] == 0)
                                            { 
                                        ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="status" value="0" type="radio" id="status0" checked>
                                                    <label class="form-check-label" for="status0">Còn hàng</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="status" value="1" type="radio" id="status1">
                                                    <label class="form-check-label" for="status1">Hết hàng</label>
                                                </div>
                                    <?php 
                                            } else
                                            {
                                    ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="status" value="0" type="radio" id="status0">
                                                    <label class="form-check-label" for="status0">Còn hàng</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="status" value="1" type="radio" id="status1" checked>
                                                    <label class="form-check-label" for="status1">Hết hàng</label>
                                                </div>
                                    <?php
                                            }
                                    ?>
                                    </div>
                                    <!-- //Tình trạng đơn hàng -->
                            <?php
                                                }
                                            }
                                        }
                                    ?>
                                            <div class="row g-2 mt-3">
                                                <div class="col-md-6">
                                                    <button type="submit" name="editProduct" class="btn btn-warning w-100 btn-lg">Lưu thay đổi</button>
                                                </div>
                                                <div class="col-md-6">
                                                    <a href="product-list.php" class="btn btn-secondary w-100 btn-lg">Hủy</a>
                                                </div>
                                            </div>
                                        </form>
                                </div>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /#page-wrapper -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>