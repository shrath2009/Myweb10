<?php
  include 'ConnectDB.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <title>เพิ่มข้อมูลสมาชิก</title>
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="h3 text-center alert alert-dark fw-bold mt-3 mb-3">เพิ่มข้อมูลสมาชิก</div>
            <div class="col-sm-6">
                <form method="POST" action="insert_member.php">
                    <label class="form-label">ชื่อสมาชิก</label>
                    <input class="form-control" placeholder="name" type="text" name="name">

                    <label class="form-label mt-3">นามสกุล</label>
                    <input class="form-control " placeholder="lastname" type="text" name="lastname">

                    <label class="form-label mt-3">เบอร์โทรศัพท์</label>
                    <input class="form-control" placeholder="tel" type="number" name="tel">

                    <label class="form-label mt-3">ชื่อเล่น</label>
                    <input class="form-control" placeholder="nickname" type="text" name="nickname">

                    <label class="form-label mt-3">อายุ</label>
                    <input class="form-control" placeholder="age" type="number" name="age">

                    <label class="form-label mt-3">เพศ</label>
                    <input class="form-control" placeholder="sex" type="text" name="age">

                    <label class="form-label mt-3">ที่อยู่</label>
                    <textarea class="form-control" placeholder="address" type="text" name="address"></textarea>


                    <input type="submit" value="Save" class="btn btn-dark mt-3">
                    <a href="show_member.php" class="btn btn-danger mt-3">Cancel</a>

                </form>
            </div>
        </div>
    </div>

</body>
</html>