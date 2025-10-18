<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Menu</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    padding: 10px;
}
button {
    display: block;
    width: 200px;
    margin: 8px auto;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
}
button:hover {
    background-color: #0056b3;
}
h3 {
    text-align: center;
    color: #333;
}
</style>
</head>
<body>

<?php
if (!isset($_SESSION['username'])) {
    echo "<h3>Chức năng (Khách)</h3>";
    echo "<form target='noidung'>";
    echo "<button formaction='xemthongtinnv.php'>Xem nhân viên</button>";
    echo "<button formaction='xemthongtinpb.php'>Xem phòng ban</button>";
    echo "<button formaction='timkiem.php'>Tìm kiếm</button>";
    echo "</form>";
} else {
    echo "<h3>Chức năng (Quản trị)</h3>";
    echo "<form target='noidung'>";
    echo "<button formaction='xemthongtinnv.php'>Xem nhân viên</button>";
    echo "<button formaction='xemthongtinpb.php'>Xem phòng ban</button>";
    echo "<button formaction='timkiem.php'>Tìm kiếm</button>";
    echo "<button formaction='form_chen.php'>Thêm nhân viên</button>";
    echo "<button formaction='form_capnhat.php'>Cập nhật phòng ban</button>";
    echo "<button formaction='xoatatca.php'>Xóa tất cả</button>";
    echo "<button formaction='dangxuat.php' target='header'>Đăng xuất</button>";
    echo "</form>";
}
?>

</body>
</html>
