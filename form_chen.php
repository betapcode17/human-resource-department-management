<?php
if (isset($_GET['check']) && isset($_GET['IDNV'])) {
    $idnv = $_GET['IDNV'];
    $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
        or die("Không thể kết nối CSDL");

    $sql = "SELECT * FROM nhanvien WHERE IDNV = '$idnv'";
    $result = mysqli_query($link, $sql);

    echo (mysqli_num_rows($result) > 0) ? "exists" : "ok";
    mysqli_close($link);
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm mới nhân viên</title>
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

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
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

<h2>Thêm mới nhân viên</h2>

<form action="xulychen.php" method="post">
    <label for="IDNV">Mã nhân viên</label>
    <input type="text" id="IDNV" name="IDNV" required>
    <div id="idError" class="error"></div>

    <label for="Hoten">Họ tên</label>
    <input type="text" id="Hoten" name="Hoten" required>

    <label for="DiaChi">Địa chỉ</label>
    <input type="text" id="DiaChi" name="DiaChi" required>

    <label for="IDPB">Phòng ban</label>
    <select id="IDPB" name="IDPB" required>
        <option value="">-- Chọn phòng ban --</option>
        <?php
        $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
            or die("Không thể kết nối CSDL");
        $sql = "SELECT IDPB, Tenpb FROM phongban";
        $result = mysqli_query($link, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['IDPB']}'>{$row['Tenpb']}</option>";
        }
        mysqli_close($link);
        ?>
    </select>

    <button type="submit" id="submitBtn">Thêm nhân viên</button>
</form>

<a class="back-link" href="chen.php">← Quay lại danh sách nhân viên</a>

<script>
document.getElementById("IDNV").addEventListener("blur", function() {
    const idnv = this.value.trim();
    const errorDiv = document.getElementById("idError");
    const submitBtn = document.getElementById("submitBtn");

    if (idnv === "") {
        errorDiv.textContent = "";
        submitBtn.disabled = false;
        return;
    }

    fetch("form_chen.php?check=1&IDNV=" + encodeURIComponent(idnv))
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "exists") {
                errorDiv.textContent = "⚠️ Mã nhân viên đã tồn tại, vui lòng nhập mã khác!";
                submitBtn.disabled = true;
            } else {
                errorDiv.textContent = "";
                submitBtn.disabled = false;
            }
        });
});
</script>

</body>
</html>
