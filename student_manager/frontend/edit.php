<?php

require '../backend/db.php';

$student = null; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    
    $stmt = $pdo->prepare("UPDATE students SET fullname=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->execute([$fullname, $email, $phone, $address, $id]);

   
    header("Location: index.php");
    exit;
}


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    
    $student = $stmt->fetch(); 

    
    if (!$student) {
        header("Location: index.php");
        exit;
    }
} else {
   
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Sinh Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h2 class="mb-4">Sửa Thông Tin Sinh Viên</h2>

                <form action="edit.php" method="POST">
                
                    <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">

                    <div class="mb-3">
                        <label for="fullname" class="form-label">Họ và Tên</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" 
                               value="<?= htmlspecialchars($student['fullname']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($student['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?= htmlspecialchars($student['phone']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($student['address']) ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Cập nhật</button>
                    <a href="index.php" class="btn btn-secondary">Hủy</a>
                </form>

            </div>
        </div>
    </div>
</body>
</html>