<?php
if (isset($_GET['IDNV'])) {
    $idnv = $_GET['IDNV'];

  
    $link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
        or die("Không thể kết nối cơ sở dữ liệu");

   
    $sql = "DELETE FROM nhanvien WHERE IDNV = '$idnv'";
    $result = mysqli_query($link, $sql);

    if ($result) {
        echo "<script>alert('Xóa nhân viên thành công!'); window.location.href='xoa.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa nhân viên!'); window.location.href='xoa.php';</script>";
    }

    mysqli_close($link);
} else {
    echo "<script>alert('Không tìm thấy mã nhân viên!'); window.location.href='xoa.php';</script>";
}
?>
