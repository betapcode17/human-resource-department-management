<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật phòng ban</title>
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

        form {
            width: 400px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[readonly] {
            background-color: #f1f1f1;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            background-color: #0078d7;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #005fa3;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0078d7;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php 
    if (isset($_REQUEST['IDPB'])) {
        $mapb = $_REQUEST['IDPB'];

        $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
            or die("Không thể kết nối CSDL");

        $sql = "SELECT * FROM phongban WHERE IDPB = '$mapb'";
        $result = mysqli_query($link, $sql);

        echo "<h2>Cập nhật thông tin phòng ban</h2>";

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<form action='xulycapnhat.php?IDPB=" . htmlspecialchars($row['IDPB']) . "' method='post'>";
                echo "<label>ID Phòng ban</label>";
                echo "<input type='text' name='IDPB' value='" . htmlspecialchars($row['IDPB']) . "' readonly>";

                echo "<label>Tên phòng ban</label>";
                echo "<input type='text' name='Tenpb' value='" . htmlspecialchars($row['Tenpb']) . "'>";

                echo "<label>Mô tả</label>";
                echo "<input type='text' name='MoTa' value='" . htmlspecialchars($row['MoTa']) . "'>";

                echo "<button type='submit'>Cập nhật</button>";
                echo "</form>";
            }
        } else {
            echo "<p style='text-align:center;color:#666;'>Không tìm thấy phòng ban có ID: " . htmlspecialchars($mapb) . ".</p>";
        }

        mysqli_close($link);
    } else {
        echo "<p style='text-align:center;color:red;'>Thiếu tham số IDPB!</p>";
    }
?>

<a class="back-link" href="capnhat.php">← Quay lại danh sách phòng ban</a>

</body>
</html>
