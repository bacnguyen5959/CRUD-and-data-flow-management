<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-box-seam"></i> ProductManager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=product-list">Sản phẩm</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Sửa sản phẩm</h1>
                <p class="text-muted">Chỉnh sửa thông tin sản phẩm: <?php echo htmlspecialchars($product['TenSP']); ?></p>
            </div>
            <div>
                <a href="index.php?page=product-detail&id=<?php echo urlencode($product['MaSP']); ?>" class="btn btn-outline-info me-2">
                    <i class="bi bi-eye"></i> Xem chi tiết
                </a>
                <a href="index.php?page=product-list" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        <!-- Thông báo lỗi -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form sửa sản phẩm -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Chỉnh sửa thông tin sản phẩm</h5>
                    </div>
                    <div class="card-body">
                        <form action="index.php?page=product-update" method="POST">
                            <input type="hidden" name="MaSP" value="<?php echo htmlspecialchars($product['MaSP']); ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="MaSP_display" class="form-label">Mã sản phẩm</label>
                                        <input type="text" class="form-control" id="MaSP_display" 
                                               value="<?php echo htmlspecialchars($product['MaSP']); ?>" 
                                               disabled>
                                        <div class="form-text">Mã sản phẩm không thể thay đổi</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="SoLuong" class="form-label">Số lượng <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="SoLuong" name="SoLuong" 
                                               placeholder="0" min="0" required
                                               value="<?php echo htmlspecialchars($product['SoLuong']); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="TenSP" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="TenSP" name="TenSP" 
                                       placeholder="Nhập tên sản phẩm" required
                                       value="<?php echo htmlspecialchars($product['TenSP']); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="DonGia" class="form-label">Đơn giá <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="DonGia" name="DonGia" 
                                           placeholder="0" min="0" step="1000" required
                                           value="<?php echo htmlspecialchars($product['DonGia']); ?>">
                                    <span class="input-group-text">VNĐ</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="HinhAnh" class="form-label">URL Hình ảnh</label>
                                <input type="url" class="form-control" id="HinhAnh" name="HinhAnh" 
                                       placeholder="https://example.com/image.jpg"
                                       value="<?php echo htmlspecialchars($product['HinhAnh'] ?? ''); ?>">
                                <div class="form-text">Để trống nếu không có hình ảnh</div>
                            </div>

                            <!-- Preview ảnh hiện tại -->
                            <?php if (!empty($product['HinhAnh'])): ?>
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh hiện tại:</label>
                                    <div class="text-center">
                                        <img src="<?php echo htmlspecialchars($product['HinhAnh']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['TenSP']); ?>" 
                                             class="img-thumbnail" 
                                             style="max-height: 200px;"
                                             onerror="this.src='https://via.placeholder.com/200x200?text=No+Image'">
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Preview ảnh mới -->
                            <div class="mb-3" id="imagePreview" style="display: none;">
                                <label class="form-label">Xem trước hình ảnh mới:</label>
                                <div class="text-center">
                                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                                </div>
                            </div>

                            <hr>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php?page=product-detail&id=<?php echo urlencode($product['MaSP']); ?>" class="btn btn-secondary me-md-2">
                                    <i class="bi bi-x-circle"></i> Hủy
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle"></i> Cập nhật sản phẩm
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview ảnh khi thay đổi URL
        document.getElementById('HinhAnh').addEventListener('input', function() {
            const url = this.value;
            const preview = document.getElementById('imagePreview');
            const img = document.getElementById('previewImg');
            
            if (url && url !== '<?php echo htmlspecialchars($product['HinhAnh'] ?? ''); ?>') {
                img.src = url;
                img.onerror = function() {
                    preview.style.display = 'none';
                };
                img.onload = function() {
                    preview.style.display = 'block';
                };
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>