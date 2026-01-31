<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProductManager - MVC Demo</title>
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
                        <a class="nav-link active" href="index.php">Dashboard</a>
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
        <div class="row mb-4">
            <div class="col">
                <h1 class="h3 mb-0">Dashboard</h1>
                <p class="text-muted">Chào mừng đến với hệ thống quản lý sản phẩm MVC</p>
            </div>
        </div>

        <!-- Message -->
        <div class="row mb-4">
            <div class="col">
                <div class="alert alert-primary" role="alert">
                    <i class="bi bi-info-circle"></i> <?php echo $message; ?>
                </div>
            </div>
        </div>

        <!-- Faker Demo -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-circle"></i> Faker Library Demo
                        </h5>
                    </div>
                    <div class="card-body">
                        <p><strong>👤 Tên người:</strong> <?php echo $faker->name; ?></p>
                        <p><strong>🏠 Địa chỉ:</strong> <?php echo $faker->address; ?></p>
                        <p><strong>📧 Email:</strong> <?php echo $faker->email; ?></p>
                        <small class="text-muted">Dữ liệu thay đổi mỗi lần refresh</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-mortarboard"></i> Student Model Demo
                        </h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Thông tin:</strong> <?php echo $sv->getInfo(); ?></p>
                        <small class="text-muted">Dữ liệu từ Student Model</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-lightning"></i> Thao tác nhanh
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="index.php?page=product-list" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-list"></i><br>
                                    Xem danh sách sản phẩm
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="index.php?page=product-add" class="btn btn-outline-success w-100">
                                    <i class="bi bi-plus-circle"></i><br>
                                    Thêm sản phẩm mới
                                </a>
                            </div>
                            <div class="col-md-4">
                                <button onclick="window.location.reload()" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-clockwise"></i><br>
                                    Làm mới dữ liệu Faker
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>