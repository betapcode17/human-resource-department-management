<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách nhân viên</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f7f9fc;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h2 {
            color: #0056b3;
            margin-bottom: 20px;
        }

        center {
            display: block;
            margin-top: 40px;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        p {
            margin: 10px 0;
        }

        .actions {
            margin-bottom: 15px;
        }

        .actions a {
            display: inline-block;
            margin: 0 8px;
            padding: 6px 12px;
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .actions a:hover {
            background-color: #0056b3;
        }

        .logout {
            color: #ff4d4d;
        }
    </style>
</head>
<body>
<?php
session_start();

$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
    or die("Không thể kết nối CSDL");

$sql = "SELECT * FROM nhanvien";
$result = mysqli_query($link, $sql);

echo "<center>";
echo "<h2>Danh sách nhân viên</h2>";

// 🔹 Nếu đã đăng nhập
if (isset($_SESSION['username'])) {
    echo "<p>Xin chào, <b>" . htmlspecialchars($_SESSION['username']) . "</b> | 
          <a class='logout' href='logout.php'>Đăng xuất</a></p>";
    echo "<div class='actions'>
            <a href='chen.php'>Thêm nhân viên</a>
            <a href='xoatatca.php' onclick='return confirm(\"Xóa tất cả nhân viên?\")'>Xóa tất cả</a>
          </div>";
}

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr>";
    echo "<th>IDNV</th><th>Họ tên</th><th>IDPB</th><th>Địa chỉ</th>";
    // 🔹 Thêm cột “Tác vụ” chỉ khi đã đăng nhập
    if (isset($_SESSION['username'])) {
        echo "<th>Tác vụ</th>";
    }
    echo "</tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['IDNV']}</td>";
        echo "<td>{$row['Hoten']}</td>";
        echo "<td>{$row['IDPB']}</td>";
        echo "<td>{$row['DiaChi']}</td>";

        // 🔹 Chỉ hiển thị “Sửa | Xóa” nếu đã đăng nhập
        if (isset($_SESSION['username'])) {
            echo "<td>
                    <a href='capnhat.php?id={$row['IDNV']}'>Sửa</a> |
                    <a href='xoa.php?id={$row['IDNV']}' onclick='return confirm(\"Xóa nhân viên này?\")'>Xóa</a>
                  </td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Không có dữ liệu trong bảng.";
}
echo "</center>";

mysqli_close($link);
?>
</body>
</html>
