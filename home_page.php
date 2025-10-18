<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Trang Quản lý Nhân sự</title>
</head>

<!-- Hàng 1: Đăng nhập -->
<frameset rows="100,*" border="1">
    <frame src="dangnhap.php" name="header" scrolling="no" noresize>

    <!-- Hàng 2: Gồm 2 cột -->
    <frameset cols="250,*" border="1">

        <!-- Cột trái: Menu chức năng -->
        <frame src="menu.php" name="menu" scrolling="auto" noresize>

        <!-- Cột phải: Nội dung hiển thị -->
        <frame src="xemthongtinnv.php" name="noidung">

    </frameset>
</frameset>
</html>
