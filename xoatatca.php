<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xóa tất cả nhân viên</title>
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
            margin-top: 30px;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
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

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php
$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
    or die("Không thể kết nối CSDL");

$sql = "SELECT * FROM nhanvien";
$result = mysqli_query($link, $sql);

echo '<h2>Danh sách nhân viên</h2>';
echo '<form action="xulyxoatatca.php" method="post">';

if ($result && mysqli_num_rows($result) > 0) {
    echo '<table>';
    echo '<tr>';
    echo '<th>IDNV</th><th>Họ tên</th><th>IDPB</th><th>Địa chỉ</th><th>Chọn</th>';
    echo '</tr>';

    while ($row = mysqli_fetch_assoc($result)) {
        $id = htmlspecialchars($row['IDNV']);
        echo '<tr>';
        echo "<td>{$row['IDNV']}</td>";
        echo "<td>{$row['Hoten']}</td>";
        echo "<td>{$row['IDPB']}</td>";
        echo "<td>{$row['DiaChi']}</td>";
        echo "<td><input type='checkbox' name='selected_ids[]' value='{$id}'></td>";
        echo '</tr>';
    }

    echo '</table>';
    echo '<div class="actions">';
    echo "<input type='submit' class='btn' value='Xóa các nhân viên đã chọn' onclick=\"return confirm('Bạn có chắc chắn muốn xóa các nhân viên đã chọn không?');\">";
    echo '</div>';
} else {
    echo '<p style="text-align:center;">Không có dữ liệu trong bảng nhân viên.</p>';
}

echo '</form>';
mysqli_close($link);
?>
</body>
</html>
