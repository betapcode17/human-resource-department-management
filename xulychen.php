<?php
$IDNV  = $_REQUEST['IDNV'];
$HoTen = $_REQUEST['Hoten'];
$IDPB  = $_REQUEST['IDPB'];
$DiaChi = $_REQUEST['DiaChi'];


$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
  or die("Không thể kết nối CSDL");


$sql = "INSERT INTO nhanvien (IDNV, Hoten, IDPB, DiaChi)
        VALUES ('$IDNV', '$HoTen', '$IDPB', '$DiaChi')";


$result = mysqli_query($link, $sql);


if ($result) {
    echo "<script>
            alert('Thêm nhân viên thành công!');
            window.location.href = 'chen.php';
          </script>";
} else {
    echo "<script>
            alert('Lỗi khi thêm nhân viên!');
            window.history.back();
          </script>";
}


mysqli_close($link);
?>
