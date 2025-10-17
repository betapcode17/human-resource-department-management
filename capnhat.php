<!-- phải có form với action xulycapnhat -->
 <!-- xulycapnhat.php?IDPH= -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem thông tin phòng ban</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f3f5f9;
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
            background: #fff;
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
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f2f8ff;
        }

        tr:hover {
            background-color: #e6f2ff;
        }

        a {
            text-decoration: none;
            color: #0078d7;
            font-weight: 600;
        }

        a:hover {
            color: #005fa3;
            text-decoration: underline;
        }

        p {
            text-align: center;
            color: #666;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php
    
    $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
        or die("Không thể kết nối cơ sở dữ liệu");

   
    $sql = "SELECT * FROM phongban";
    $result = mysqli_query($link, $sql);

   
    echo "<h2>Danh sách phòng ban</h2>";

    if ($result && mysqli_num_rows($result) > 0) {
         echo "<form action='xulycapnhat.php' method='GET'>";
        echo "<table>";
        echo "<tr>";
        echo "<th>IDPB</th>";
        echo "<th>Tên phòng ban</th>";
        echo "<th>Mô tả</th>";
        echo "<th>Xem nhân viên</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['IDPB']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Tenpb']) . "</td>";
            echo "<td>" . htmlspecialchars($row['MoTa']) . "</td>";
            echo "<td><a href='form_capnhat.php?IDPB=" . urlencode($row['IDPB']) . "'>Cập nhật</a></td>";
            echo "</tr>";
        }

        echo "</table>";
         echo "</form>";
    } else {
        echo "<p>Không có dữ liệu trong bảng phòng ban.</p>";
    }

    mysqli_close($link);
    ?>
</body>
</html>
