1. Database
   Database sử dụng: MySQL
   SQL queries sử dụng:

CREATE DATABASE IF NOT EXISTS qlnhansu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE qlnhansu;

CREATE TABLE IF NOT EXISTS Users (
                                     admin_id INT(10) NOT NULL AUTO_INCREMENT,
                                     admin_email VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                                     admin_password VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                                     images VARCHAR(255) COLLATE utf8mb4_unicode_ci,
                                     PRIMARY KEY (admin_id),
                                     UNIQUE KEY unique_email (admin_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO Users (admin_email, admin_password, images) VALUES
                                                            ('admin@example.com', 'password123', 'default-avatar.png'),
                                                            ('user1@example.com', 'pass456', 'avatar1.png');

2. Extension sử dụng: MySQli

3. Lưu ý: Phải enable extension gd trong file PHP.ini
  tìm file chua PHP -> tìm file PHP.ini -> tìm dòng ";extension=gd" -> xóa ";"

4. Những phần sử dụng AI
- Frontend
- Upload.php để xử lý khi đưa ảnh dạng file vào
