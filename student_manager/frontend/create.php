<?php

require '../backend/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    
    $stmt = $pdo->prepare("INSERT INTO students (fullname, email, phone, address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$fullname, $email, $phone, $address]);

    
    header("Location: index.php");
    exit; 
}
?>
 
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Sinh Viên Mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h2 class="mb-4">Tạo Sinh Viên Mới</h2>
                
                <form action="create.php" method="POST">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Họ và Tên</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Tạo Sinh Viên</button>
                    <a href="index.php" class="btn btn-secondary">Quay lại Danh sách</a>
                </form>

            </div>
        </div>
    </div>
</body>
</html>