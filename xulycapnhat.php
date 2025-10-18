<?php
$ID  = $_REQUEST['IDPB'];
$tenPB = $_REQUEST['Tenpb'];
$mota = $_REQUEST['MoTa'];

$link = mysqli_connect("localhost", "root", "", "dulieu", 3307)
    or die("Không thể kết nối CSDL");
$tenPB = mysqli_real_escape_string($link, $tenPB);
$mota = mysqli_real_escape_string($link, $mota);

$sql = "UPDATE phongban SET Tenpb = '$tenPB', MoTa = '$mota' WHERE IDPB = '$ID'";

$result = mysqli_query($link, $sql);

if ($result) {
    header("Location: capnhat.php"); 
    exit();
} else {
    echo "Lỗi cập nhật: " . mysqli_error($link);
}

mysqli_close($link);
?>
