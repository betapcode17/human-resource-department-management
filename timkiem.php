<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h2, h3 {
            color: #0056b3;
        }

        center {
            display: block;
            margin-top: 40px;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table th {
            background-color: #007bff;
            color: white;
            padding: 12px;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        form {
            background-color: white;
            width: 400px;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            width: 70%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 4px rgba(0,123,255,0.3);
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        button:hover {
            background-color: #0056b3;
        }

        label {
            margin-right: 10px;
        }

        p {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <center>
        <!-- Form tìm kiếm -->
        <form action="" method="POST">
            <h2>Tìm kiếm</h2>
            <p>
                <label><input type="radio" name="type" value="id" required> IDNV</label>
                <label><input type="radio" name="type" value="name"> Họ tên</label>
                <label><input type="radio" name="type" value="address"> Địa chỉ</label>
            </p>
            <p>
                <input type="text" name="keyword" placeholder="Nhập từ khóa..." required>
                <button type="submit" name="search">🔍 Tìm</button>
            </p>
        </form>
    </center>

<?php
$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
    or die("Không thể kết nối CSDL");

if (isset($_POST['search'])) {
    $type = $_POST['type'];
    $keyword = trim($_POST['keyword']);

    if ($type == 'id') {
        $sql = "SELECT * FROM nhanvien WHERE IDNV LIKE '%$keyword%'";
    } elseif ($type == 'name') {
        $sql = "SELECT * FROM nhanvien WHERE Hoten LIKE '%$keyword%'";
    } elseif ($type == 'address') {
        $sql = "SELECT * FROM nhanvien WHERE DiaChi LIKE '%$keyword%'";
    }

    $result = mysqli_query($link, $sql);

    echo "<center>";
    if ($result && mysqli_num_rows($result) > 0) {
        echo "<h3>Kết quả tìm kiếm:</h3>";
        echo "<table>";
        echo "<tr>
                <th>IDNV</th>
                <th>Họ tên</th>
                <th>IDPB</th>
                <th>Địa chỉ</th>
              </tr>";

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
        echo "<p style='color:red;'>Không tìm thấy dữ liệu phù hợp.</p>";
    }
    echo "</center>";

    mysqli_free_result($result);
    mysqli_close($link);
}
?>
</body>
</html>
