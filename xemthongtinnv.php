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

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr>
            <th>IDNV</th>
            <th>Họ tên</th>
            <th>IDPB</th>
            <th>Địa chỉ</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['IDNV']}</td>";
        echo "<td>{$row['Hoten']}</td>";
        echo "<td>{$row['IDPB']}</td>";
        echo "<td>{$row['DiaChi']}</td>";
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
