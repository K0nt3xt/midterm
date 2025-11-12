<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_NAME', 'qlnhansu');

function getDbConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die(json_encode([
            'success' => false,
            'message' => 'Kết nối thất bại: ' . $conn->connect_error
        ]));
    }

    $conn->set_charset('utf8mb4');

    return $conn;
}
?>