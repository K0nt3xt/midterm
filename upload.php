<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $result = handleImageUpload($_FILES['avatar']);

    if ($result['success']) {
        // Return the uploaded image path
        echo json_encode($result);
    } else {
        // Return error message
        echo json_encode($result);
    }
    exit;
}
// Hàm xử lý upload và resize ảnh
function handleImageUpload($file): array
{
    $uploadDir = 'uploads/';

    // Tạo thư mục uploads nếu chưa có
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Kiểm tra file có phải là ảnh không
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP)'];
    }

    // Kiểm tra kích thước file (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Kích thước file không được vượt quá 5MB'];
    }

    // Tạo tên file unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('avatar_') . '.' . $extension;
    $filepath = $uploadDir . $filename;

    // Resize và crop ảnh về 100x100
    if (resizeAndCropImage($file['tmp_name'], $filepath, 100, 100)) {
        return ['success' => true, 'path' => $filepath];
    } else {
        return ['success' => false, 'message' => 'Không thể xử lý ảnh'];
    }
}

// Hàm resize và crop ảnh
function resizeAndCropImage($sourcePath, $destinationPath, $width, $height): bool
{
    // Lấy thông tin ảnh gốc
    list($sourceWidth, $sourceHeight, $sourceType) = getimagesize($sourcePath);

    // Tạo resource từ ảnh gốc
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($sourcePath);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($sourcePath);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($sourcePath);
            break;
        case IMAGETYPE_WEBP:
            $sourceImage = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false;
    }

    // Tính toán crop để giữ tỉ lệ vuông
    $sourceRatio = $sourceWidth / $sourceHeight;
    $targetRatio = $width / $height;

    if ($sourceRatio > $targetRatio) {
        // Ảnh rộng hơn - crop chiều rộng
        $newWidth = $sourceHeight * $targetRatio;
        $newHeight = $sourceHeight;
        $sourceX = ($sourceWidth - $newWidth) / 2;
        $sourceY = 0;
    } else {
        // Ảnh cao hơn - crop chiều cao
        $newWidth = $sourceWidth;
        $newHeight = $sourceWidth / $targetRatio;
        $sourceX = 0;
        $sourceY = ($sourceHeight - $newHeight) / 2;
    }

    // Tạo ảnh mới với kích thước mong muốn
    $destinationImage = imagecreatetruecolor($width, $height);

    // Preserve transparency cho PNG và GIF
    if ($sourceType == IMAGETYPE_PNG || $sourceType == IMAGETYPE_GIF) {
        imagealphablending($destinationImage, false);
        imagesavealpha($destinationImage, true);
        $transparent = imagecolorallocatealpha($destinationImage, 255, 255, 255, 127);
        imagefilledrectangle($destinationImage, 0, 0, $width, $height, $transparent);
    }

    // Copy và resize
    imagecopyresampled(
        $destinationImage,
        $sourceImage,
        0, 0,
        $sourceX, $sourceY,
        $width, $height,
        $newWidth, $newHeight
    );

    // Lưu ảnh
    $result = false;
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            $result = imagejpeg($destinationImage, $destinationPath, 90);
            break;
        case IMAGETYPE_PNG:
            $result = imagepng($destinationImage, $destinationPath, 9);
            break;
        case IMAGETYPE_GIF:
            $result = imagegif($destinationImage, $destinationPath);
            break;
        case IMAGETYPE_WEBP:
            $result = imagewebp($destinationImage, $destinationPath, 90);
            break;
    }

    // Giải phóng bộ nhớ
    imagedestroy($sourceImage);
    imagedestroy($destinationImage);

    return $result;
}
