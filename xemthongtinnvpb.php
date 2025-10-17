<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem thông tin nhân viên theo phòng ban</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background-color: #f3f5f9;
            margin: 0;
            padding: 40px 0;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
        }

        th {
            background-color: #0078d7;
            color: white;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f2f8ff;
        }

        tr:hover {
            background-color: #e6f2ff;
        }

        a {
            color: #0078d7;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            color: #005fa3;
            text-decoration: underline;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 16px;
        }

        .no-data {
            text-align: center;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <?php
    $mapb = $_REQUEST['IDPB'];

    $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
        or die("Không thể kết nối CSDL");

    $sql = "SELECT * FROM nhanvien WHERE IDPB = '$mapb'";
    $result = mysqli_query($link, $sql);

    echo "<h2>Danh sách nhân viên của phòng ban: $mapb</h2>";

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr><th>IDNV</th><th>Họ tên</th><th>IDPB</th><th>Địa chỉ</th></tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['IDNV']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Hoten']) . "</td>";
            echo "<td>" . htmlspecialchars($row['IDPB']) . "</td>";
            echo "<td>" . htmlspecialchars($row['DiaChi']) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p class='no-data'>Không có nhân viên nào trong phòng ban này.</p>";
    }

    echo "<a class='back-link' href='xemthongtinpb.php'>← Quay lại danh sách phòng ban</a>";

    mysqli_close($link);
    ?>
</body>
</html>
