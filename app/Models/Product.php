<?php

namespace App\Models;

class Product extends BaseModel 
{
    public function all() 
    {
        $sql = "SELECT * FROM sanpham ORDER BY MaSP";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
    
    public function find($id) 
    {
        $sql = "SELECT * FROM sanpham WHERE MaSP = ?";
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    public function insert($data) 
    {
        $sql = "INSERT INTO sanpham (MaSP, TenSP, DonGia, SoLuong, HinhAnh) VALUES (?, ?, ?, ?, ?)";
        return $this->query($sql, [
            $data['MaSP'],
            $data['TenSP'],
            $data['DonGia'],
            $data['SoLuong'],
            $data['HinhAnh'] ?? null
        ]);
    }
    
    public function update($id, $data) 
    {
        $sql = "UPDATE sanpham SET TenSP = ?, DonGia = ?, SoLuong = ?, HinhAnh = ? WHERE MaSP = ?";
        return $this->query($sql, [
            $data['TenSP'],
            $data['DonGia'],
            $data['SoLuong'],
            $data['HinhAnh'] ?? null,
            $id
        ]);
    }
    
    public function delete($id) 
    {
        $sql = "DELETE FROM sanpham WHERE MaSP = ?";
        return $this->query($sql, [$id]);
    }
    
    public function search($keyword) 
    {
        $sql = "SELECT * FROM sanpham WHERE TenSP LIKE ? ORDER BY MaSP";
        $stmt = $this->query($sql, ["%$keyword%"]);
        return $stmt->fetchAll();
    }
}