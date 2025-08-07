<?php 
include 'ConnectDB.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $nickname = mysqli_real_escape_string($conn, $_POST['nickname']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $sex = mysqli_real_escape_string($conn, $_POST['sex']);

    $sql = "INSERT INTO table_member (name, lastname, tel, address, nickname, age, sex)  
            VALUES ('$name', '$lastname', '$tel', '$address', '$nickname', '$age', '$sex')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('บันทึกข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "<script>alert('บันทึกข้อมูลไม่สำเร็จ');</script>";
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }

    mysqli_close($conn);

} else {
    echo "ไม่สามารถเข้าถึงหน้านี้โดยตรงได้";
    exit();
}
?>
