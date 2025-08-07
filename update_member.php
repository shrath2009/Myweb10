<?php
    include 'ConnectDB.php';

    $id = $_POST['id'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $tel = $_POST['tel'];
    $nickname = $_POST['nickname'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];

    $sql = "UPDATE table_member SET name = '$name', lastname = '$lastname', tel = '$tel' , nickname = '$nickname', age = '$age' , sex = '$sex' , address = '$address'  WHERE id = '$id'";
    
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ')</script>";
        echo "<script>window.location='show_member.php'</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด')</script>";
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>