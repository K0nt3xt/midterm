<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

$conn = getDbConnection();

$sql = "SELECT admin_id, admin_email, images FROM Users ORDER BY admin_id DESC";
$result = $conn->query($sql);

$users = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'data' => $users,
    'total' => count($users)
]);

$conn->close();
?>