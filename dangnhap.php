<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        /* Tổng thể */
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        /* Khung đăng nhập */
        form {
            background-color: white;
            width: 360px;
            margin-top: 100px;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px 5px;
            font-size: 15px;
        }

        /* Ô nhập */
        input[type="text"],
        input[type="password"] {
            width: 95%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.2s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 4px rgba(0,123,255,0.3);
            outline: none;
        }

        /* Nút đăng nhập */
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 16px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Lỗi */
        p {
            margin-top: 15px;
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<?php
session_start();

$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
    or die("Không thể kết nối CSDL");

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($link, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        header("Location: xemthongtinnv.php");
        exit();
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}
mysqli_close($link);
?>

<center>
    <form method="POST">
        <h2>Đăng nhập hệ thống</h2>
        <table>
            <tr>
                <td>Tên đăng nhập:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Mật khẩu:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" name="login">Đăng nhập</button>
                </td>
            </tr>
        </table>
        <?php 
        if (isset($error)) echo "<p>$error</p>";
        ?>
    </form>
</center>

</body>
</html>
