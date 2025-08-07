<?php include 'ConnectDB.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลสมาชิก</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center h4">
            <div class="bs-primary me-1"></div>ข้อมูลสมาชิก
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <a href="fr_member.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> เพิ่มข้อมูล
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>รหัส</th>
                            <th>ชื่อ</th>
                            <th>นามสกุล</th>
                            <th>เบอร์โทร</th>
                            <th>ชื่อเล่น</th>
                            <th>อายุ</th>
                            <th>เพศ</th>
                            <th>ที่อยู่</th>
                            <th>แก้ไข</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM table_member";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['lastname'] ?></td>
                            <td><?= $row['tel'] ?></td>
                            <td><?= $row['nickname'] ?></td>
                            <td><?= $row['age'] ?></td>
                            <td><?= $row['sex'] ?></td>
                            <td><?= $row['address'] ?></td>
                            <td>
                                <a href="edit_member.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                            <td>
                                <a href="delete_member.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDel(this.href);">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } mysqli_close($conn); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    function confirmDel(url) {
        if (confirm("ยืนยันการลบข้อมูล?")) {
            window.location.href = url;
        }
        return false;
    }
</script>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>