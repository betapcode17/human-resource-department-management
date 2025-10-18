<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f5f9;
            margin: 0;
            margin-top: 20px;
            padding: 10px;
            text-align: center;
        }

        form {
            display: inline-block;
        }

        input[type="text"], input[type="password"] {
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 6px 12px;
            background-color: #0078d7;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005fa3;
        }

        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }

        .success {
            color: green;
            margin-top: 10px;
            font-size: 14px;
        }

        .info {
            color: #333;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .top-bar {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    background-color: #f3f5f9;
    padding: 10px;
}

.top-bar span {
    font-size: 15px;
    color: #333;
}

.success {
    color: green;
    font-weight: 500;
}

button {
    padding: 6px 12px;
    background-color: #0078d7;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #005fa3;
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
    echo "<script>
        alert('Đăng nhập thành công!');
        window.top.location.reload(); // Tải lại toàn bộ trang frameset (home_page.php)
    </script>";
    exit();
}
 else {
        $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}

if (isset($_POST['logout'])) {
    session_destroy();

    echo "<script>
            parent.window.location.href = 'home_page.php';
          </script>";
    exit();
}


mysqli_close($link);
?>

<?php if (!isset($_SESSION['username'])): ?>
    <form method="POST">
        <label>Tên đăng nhập:</label>
        <input type="text" name="username" required>

        <label>Mật khẩu:</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Đăng nhập</button>
    </form>

    <?php 
    if (isset($error)) echo "<div class='error'>$error</div>";
    if (isset($success)) echo "<div class='success'>$success</div>";
    ?>
<?php else: ?>
    <div class="top-bar">
        <span>Xin chào, <b><?= $_SESSION['username'] ?></b>!</span>
        <form method="POST" style="display:inline;">
            <button type="submit" name="logout">Đăng xuất</button>
        </form>
        <span class="success">Đăng nhập thành công!</span>
    </div>
<?php endif; ?>


</body>
</html>
