<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDbConnection();

    $admin_id = isset($_POST['admin_id']) ? intval($_POST['admin_id']) : 0;
    $admin_email = isset($_POST['admin_email']) ? trim($_POST['admin_email']) : '';
    $admin_password = isset($_POST['admin_password']) ? trim($_POST['admin_password']) : '';
    $images = isset($_POST['images']) ? trim($_POST['images']) : '';

    if ($admin_id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID không hợp lệ!'
        ]);
        exit;
    }

    if (empty($admin_email)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email không được để trống!'
        ]);
        exit;
    }

    // Validate email format
    if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email không hợp lệ!'
        ]);
        exit;
    }

    $check_stmt = $conn->prepare("SELECT admin_id FROM Users WHERE admin_email = ? AND admin_id != ?");
    $check_stmt->bind_param("si", $admin_email, $admin_id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email đã được sử dụng bởi người dùng khác!'
        ]);
        $check_stmt->close();
        $conn->close();
        exit;
    }
    $check_stmt->close();

    if (!empty($admin_password)) {
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE Users SET admin_email = ?, admin_password = ?, images = ? WHERE admin_id = ?");
        $stmt->bind_param("sssi", $admin_email, $hashed_password, $images, $admin_id);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET admin_email = ?, images = ? WHERE admin_id = ?");
        $stmt->bind_param("ssi", $admin_email, $images, $admin_id);
    }

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Cập nhật thành công!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Không có thay đổi hoặc ID không tồn tại!'
            ]);
        }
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
?>