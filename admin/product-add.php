<meta charset="utf-8">
<?php
    require_once('../model/connect.php');
    error_reporting(2);

    if (isset($_GET['notimage'])) {
        $noimage = 'Vui lòng chọn hình ảnh hợp lệ!';
    } else {
        $noimage = '';
    }
?>
<!-- Bootstrap 5 for modern admin UI -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="product-add.css">

<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 d-flex justify-content-between align-items-center mb-3">
                <h1 class="page-header mb-0">Thêm sản phẩm</h1>
                <a href="product-list.php" class="btn btn-outline-secondary">Quay lại danh sách</a>
            </div><!-- /.col-lg-12 -->

            <div class="col-lg-8">
                <?php if(!empty($noimage)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($noimage); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card p-3 p-md-4 mb-4">
                <form action="productadd-back.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" class="form-control" name="txtName" placeholder="Nhập tên sản phẩm" required/>
                    </div>
                    <!-- //Tên sản phẩm -->

                    <div class="mb-3">
                        <label class="form-label">Danh mục sản phẩm</label>
                        <select class="form-select" name="category">
                        <?php
                            $sql = "SELECT * FROM categories";
                            $result = mysqli_query($conn,$sql);
                            if($result)
                            {
                                while($row = mysqli_fetch_assoc($result))
                                {
                        ?>
                                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>   
                        <?php
                                }
                            }
                       ?>
                        </select>
                    </div>
                    <!-- //Danh mục sản phẩm -->
                       
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-0">
                                <label class="form-label">Giá sản phẩm</label>
                                <input type ="number"  class="form-control" name="txtPrice" placeholder="Nhập giá sản phẩm" min="20000" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-0">
                                <label class="form-label">Phần trăm giảm (nếu có)</label>
                                <input type = "number" class="form-control" name="txtSalePrice" placeholder="Nhập % giảm" value="0" min="0" max="50"/>
                            </div>
                        </div>
                    </div>
                    <!-- //Giá sản phẩm -->
                    
                    <div class="mt-3">
                        <label class="form-label">Số lượng sản phẩm</label>
                        <input type="number" class="form-control" name="txtNumber" placeholder="Nhập số lượng sản phẩm" required/>
                    </div>
                    <!-- //Số lượng sản phẩm -->

                    <div class="mt-3">
                        <label class="form-label">Chọn hình ảnh sản phẩm</label>
                        <input class="form-control" type="file" name="FileImage" accept="image/*" required>
                    </div>
                    <!-- //Chọn hình ảnh sản phẩm -->

                    <div class="mt-3">
                        <label class="form-label">Nhập từ cho khách hàng tìm kiếm</label>
                        <input class="form-control" name="txtKeyword" placeholder="Nhập từ khóa tìm kiếm" />
                    </div>
                    <!-- //Nhập từ cho khách hàng tìm kiếm -->

                    <div class="mt-3">
                        <label class="form-label">Mô tả sản phẩm</label>
                        <textarea class="form-control" rows="3" name="txtDescript" placeholder="Mô tả ngắn gọn về sản phẩm"></textarea>
                    </div>
                    <!-- //Mô tả sản phẩm -->
                   
                    <div class="row g-2 mt-3">
                        <div class="col-md-6">
                            <button type="submit" name="addProduct" class="btn btn-warning w-100 btn-lg">Thêm</button>
                        </div>
                        <div class="col-md-6">
                            <button type="reset" class="btn btn-secondary w-100 btn-lg">Thiết lập lại</button>
                        </div>
                    </div>
                    <!-- /.row buttons -->
                </form>
                </div>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div><!-- /#page-wrapper -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>