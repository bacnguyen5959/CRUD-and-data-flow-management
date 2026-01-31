<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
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
                        <a class="nav-link active" href="index.php?page=product-list">Sản phẩm</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Danh sách sản phẩm</h1>
                <p class="text-muted">Quản lý tất cả sản phẩm trong hệ thống</p>
            </div>
            <div>
                <a href="index.php?page=product-add" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Thêm sản phẩm
                </a>
            </div>
        </div>

        <!-- Search -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" action="index.php" class="d-flex">
                    <input type="hidden" name="page" value="product-list">
                    <input type="text" class="form-control me-2" name="search" 
                           placeholder="Tìm kiếm sản phẩm..." 
                           value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit" class="btn btn-outline-primary">Tìm kiếm</button>
                    <?php if (!empty($_GET['search'])): ?>
                        <a href="index.php?page=product-list" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-x"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Danh sách sản phẩm 
                    <?php if (!empty($_GET['search'])): ?>
                        - Kết quả tìm kiếm: "<?php echo htmlspecialchars($_GET['search']); ?>"
                    <?php endif; ?>
                    (<?php echo count($products); ?> sản phẩm)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($products)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Hình ảnh</th>
                                    <th>Số lượng</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($product['MaSP']); ?></span>
                                    </td>
                                    <td>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($product['TenSP']); ?></h6>
                                    </td>
                                    <td class="fw-bold text-success">
                                        <?php echo number_format($product['DonGia'], 0, ',', '.'); ?> VNĐ
                                    </td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($product['HinhAnh'] ?: 'https://via.placeholder.com/50x50'); ?>" 
                                             class="rounded" width="50" height="50" style="object-fit: cover;"
                                             onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'">
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo $product['SoLuong']; ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?page=product-detail&id=<?php echo urlencode($product['MaSP']); ?>" 
                                               class="btn btn-outline-info" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="index.php?page=product-edit&id=<?php echo urlencode($product['MaSP']); ?>" 
                                               class="btn btn-outline-warning" title="Sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?page=product-delete&id=<?php echo urlencode($product['MaSP']); ?>" 
                                               class="btn btn-outline-danger" title="Xóa"
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h4 class="text-muted mt-3">
                            <?php echo !empty($_GET['search']) ? 'Không tìm thấy sản phẩm nào' : 'Chưa có sản phẩm nào'; ?>
                        </h4>
                        <p class="text-muted">
                            <?php if (!empty($_GET['search'])): ?>
                                Thử tìm kiếm với từ khóa khác hoặc <a href="index.php?page=product-list">xem tất cả sản phẩm</a>
                            <?php else: ?>
                                <a href="index.php?page=product-add" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-circle"></i> Thêm sản phẩm đầu tiên
                                </a>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>