<?php
if (isset($_POST['selected_ids']) && is_array($_POST['selected_ids'])) {
    $ids = $_POST['selected_ids'];

   
    $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
        or die("Không thể kết nối cơ sở dữ liệu");

  
    $deleted = 0;
    foreach ($ids as $id) {
        $id = mysqli_real_escape_string($link, $id);
        $sql = "DELETE FROM nhanvien WHERE IDNV = '$id'";
        if (mysqli_query($link, $sql)) {
            $deleted++;
        }
    }

    mysqli_close($link);

    echo "<script>
        alert('Đã xóa thành công {$deleted} nhân viên!');
        window.location.href='xoatatca.php';
    </script>";
} else {
    echo "<script>
        alert('Vui lòng chọn ít nhất một nhân viên để xóa!');
        window.location.href='xoatatca.php';
    </script>";
}
?>
