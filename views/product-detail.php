<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm</title>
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
                <h1 class="h3 mb-0">Chi tiết sản phẩm</h1>
                <p class="text-muted"><?php echo htmlspecialchars($product['TenSP']); ?></p>
            </div>
            <div>
                <a href="index.php?page=product-edit&id=<?php echo urlencode($product['MaSP']); ?>" class="btn btn-warning me-2">
                    <i class="bi bi-pencil"></i> Sửa
                </a>
                <a href="index.php?page=product-list" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        <!-- Chi tiết sản phẩm -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Hình ảnh sản phẩm</h5>
                    </div>
                    <div class="card-body text-center">
                        <?php if (!empty($product['HinhAnh'])): ?>
                            <img src="<?php echo htmlspecialchars($product['HinhAnh']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['TenSP']); ?>" 
                                 class="img-fluid rounded shadow"
                                 style="max-height: 400px; object-fit: cover;"
                                 onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x400?text=No+Image" 
                                 alt="No Image" 
                                 class="img-fluid rounded shadow"
                                 style="max-height: 400px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Thông tin sản phẩm</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold text-muted" style="width: 30%;">Mã sản phẩm:</td>
                                <td>
                                    <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($product['MaSP']); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Tên sản phẩm:</td>
                                <td>
                                    <h5 class="mb-0"><?php echo htmlspecialchars($product['TenSP']); ?></h5>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Đơn giá:</td>
                                <td>
                                    <h4 class="text-success mb-0">
                                        <?php echo number_format($product['DonGia'], 0, ',', '.'); ?> VNĐ
                                    </h4>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Số lượng:</td>
                                <td>
                                    <span class="badge bg-info fs-6"><?php echo htmlspecialchars($product['SoLuong']); ?> sản phẩm</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Trạng thái:</td>
                                <td>
                                    <?php if ($product['SoLuong'] > 0): ?>
                                        <span class="badge bg-success fs-6">
                                            <i class="bi bi-check-circle"></i> Còn hàng
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger fs-6">
                                            <i class="bi bi-x-circle"></i> Hết hàng
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                        
                        <hr>
                        
                        <!-- Hành động -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?page=product-edit&id=<?php echo urlencode($product['MaSP']); ?>" 
                               class="btn btn-warning me-md-2">
                                <i class="bi bi-pencil"></i> Chỉnh sửa
                            </a>
                            <a href="index.php?page=product-delete&id=<?php echo urlencode($product['MaSP']); ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                <i class="bi bi-trash"></i> Xóa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>