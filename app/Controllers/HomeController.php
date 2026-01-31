<?php

namespace App\Controllers;

use App\Models\Student;

class HomeController 
{
    public function index() 
    {
        // 1. Chuẩn bị dữ liệu (Giả lập Model)
        $message = "Chào mừng đến với MVC!";
        $faker = \Faker\Factory::create('vi_VN');
        $sv = new Student();
        
        // 2. Gọi View và truyền dữ liệu
        include 'views/home.php';
    }
}