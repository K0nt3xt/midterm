<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDbConnection();

    // Lấy admin_id từ POST
    $admin_id = isset($_POST['admin_id']) ? intval($_POST['admin_id']) : 0;

    if ($admin_id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID không hợp lệ!'
        ]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM Users WHERE admin_id = ?");
    $stmt->bind_param("i", $admin_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Xóa người dùng thành công!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy người dùng với ID này!'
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