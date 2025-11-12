<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
require_once 'upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDbConnection();

    $admin_email = isset($_POST['admin_email']) ? trim($_POST['admin_email']) : '';
    $admin_password = isset($_POST['admin_password']) ? trim($_POST['admin_password']) : '';

    $imagePath = 'default-avatar.png'; // Default fallback

    if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] === UPLOAD_ERR_OK) {
        $result = handleImageUpload($_FILES['imageFile']);
        if ($result['success']) {
            $imagePath = $result['path'];
        }
    } elseif (isset($_POST['images']) && !empty(trim($_POST['images']))) {
        $imagePath = trim($_POST['images']);
    }

    if (empty($admin_email) || empty($admin_password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email và mật khẩu không được để trống!'
        ]);
        exit;
    }

    if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email không hợp lệ!'
        ]);
        exit;
    }

    $check_stmt = $conn->prepare("SELECT admin_id FROM Users WHERE admin_email = ?");
    $check_stmt->bind_param("s", $admin_email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email đã tồn tại trong hệ thống!'
        ]);
        $check_stmt->close();
        $conn->close();
        exit;
    }
    $check_stmt->close();

    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO Users (admin_email, admin_password, images) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $admin_email, $hashed_password, $imagePath);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Thêm người dùng thành công!',
            'admin_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $stmt->error
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Phương thức không hợp lệ!'
    ]);
}
