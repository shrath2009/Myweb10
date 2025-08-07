<?php
    include 'ConnectDB.php';
   $idm = $_GET['id'];
   $sql = "DELETE FROM table_member WHERE id = '$idm' ";
   $result = mysqli_query($conn , $sql);
   
   if ($result) {
    echo "<script>alert('delete complete')</script>";
    echo "<script>window.location='show_member.php';</script>";
   } else {
    echo "Error : " . $sql . "<br>" . mysqli_error($conn);
    echo "<script>alert('delete incomplete');</script>";
   }

   mysqli_close($conn);
?>