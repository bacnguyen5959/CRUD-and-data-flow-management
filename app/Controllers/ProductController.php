<?php

namespace App\Controllers;

use App\Models\Product;

class ProductController 
{
    private $productModel;
    
    public function __construct() 
    {
        $this->productModel = new Product();
    }
    
    public function index() 
    {
        $search = $_GET['search'] ?? '';
        
        if (!empty($search)) {
            $products = $this->productModel->search($search);
        } else {
            $products = $this->productModel->all();
        }
        
        include 'views/product-list.php';
    }
    
    public function show() 
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        $product = $this->productModel->find($id);
        if (!$product) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        include 'views/product-detail.php';
    }
    
    public function create() 
    {
        include 'views/product-add.php';
    }
    
    public function store() 
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=product-add");
            exit;
        }
        
        // Validate dữ liệu
        $errors = [];
        if (empty($_POST['MaSP'])) $errors[] = "Mã sản phẩm không được trống";
        if (empty($_POST['TenSP'])) $errors[] = "Tên sản phẩm không được trống";
        if (empty($_POST['DonGia']) || !is_numeric($_POST['DonGia'])) $errors[] = "Đơn giá phải là số";
        if (empty($_POST['SoLuong']) || !is_numeric($_POST['SoLuong'])) $errors[] = "Số lượng phải là số";
        
        if (!empty($errors)) {
            $errorMessage = implode(", ", $errors);
            header("Location: index.php?page=product-add&error=" . urlencode($errorMessage));
            exit;
        }
        
        // Lưu dữ liệu
        $data = [
            'MaSP' => $_POST['MaSP'],
            'TenSP' => $_POST['TenSP'],
            'DonGia' => $_POST['DonGia'],
            'SoLuong' => $_POST['SoLuong'],
            'HinhAnh' => $_POST['HinhAnh'] ?? null
        ];
        
        $this->productModel->insert($data);
        header("Location: index.php?page=product-list&success=Thêm sản phẩm thành công");
        exit;
    }
    
    public function edit() 
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        $product = $this->productModel->find($id);
        if (!$product) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        include 'views/product-edit.php';
    }
    
    public function update() 
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        $id = $_POST['MaSP'] ?? null;
        if (!$id) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        // Validate dữ liệu
        $errors = [];
        if (empty($_POST['TenSP'])) $errors[] = "Tên sản phẩm không được trống";
        if (empty($_POST['DonGia']) || !is_numeric($_POST['DonGia'])) $errors[] = "Đơn giá phải là số";
        if (empty($_POST['SoLuong']) || !is_numeric($_POST['SoLuong'])) $errors[] = "Số lượng phải là số";
        
        if (!empty($errors)) {
            $errorMessage = implode(", ", $errors);
            header("Location: index.php?page=product-edit&id=$id&error=" . urlencode($errorMessage));
            exit;
        }
        
        // Cập nhật dữ liệu
        $data = [
            'TenSP' => $_POST['TenSP'],
            'DonGia' => $_POST['DonGia'],
            'SoLuong' => $_POST['SoLuong'],
            'HinhAnh' => $_POST['HinhAnh'] ?? null
        ];
        
        $this->productModel->update($id, $data);
        header("Location: index.php?page=product-list&success=Cập nhật sản phẩm thành công");
        exit;
    }
    
    public function destroy() 
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?page=product-list");
            exit;
        }
        
        $this->productModel->delete($id);
        header("Location: index.php?page=product-list&success=Xóa sản phẩm thành công");
        exit;
    }
}