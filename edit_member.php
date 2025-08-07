<?php
    include 'ConnectDB.php';
    mysqli_set_charset($conn, "utf8"); // รองรับภาษาไทย

    $id = $_GET['id'];
    $sql = "SELECT * FROM table_member WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
?>  
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"> <!-- สำคัญมากสำหรับภาษาไทย -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลสมาชิก</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-info text-white text-center">
                    <h4 class="mb-0">แก้ไขข้อมูลสมาชิก</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="update_member.php">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">ชื่อ</label>
                            <input class="form-control" type="text" name="name" value="<?= $row['name'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">นามสกุล</label>
                            <input class="form-control" type="text" name="lastname" value="<?= $row['lastname'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input class="form-control" type="text" name="tel" value="<?= $row['tel'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ชื่อเล่น</label>
                            <input class="form-control" type="text" name="nickname" value="<?= $row['nickname'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">อายุ</label>
                            <input class="form-control" type="number" name="age" value="<?= $row['age'] ?>" required min="0" max="120">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">เพศ</label>
                            <select name="sex" class="form-select" required>
                                <option value="">-- เลือกเพศ --</option>
                                <option value="ชาย" <?= $row['sex'] == 'ชาย' ? 'selected' : '' ?>>ชาย</option>
                                <option value="หญิง" <?= $row['sex'] == 'หญิง' ? 'selected' : '' ?>>หญิง</option>
                                <option value="อื่น ๆ" <?= $row['sex'] == 'อื่น ๆ' ? 'selected' : '' ?>>อื่น ๆ</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ที่อยู่</label>
                            <textarea name="address" class="form-control" rows="3" required><?= $row['address'] ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="show_member.php" class="btn btn-danger">ยกเลิก</a>
                            <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>