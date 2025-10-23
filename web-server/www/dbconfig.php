<?php
// เปลี่ยนค่าถ้าต้องการ (สอดคล้องกับ docker-compose)
$DB_HOST = 'movie-db';    // ชื่อ service ใน docker-compose
$DB_NAME = 'moviedb';
$DB_USER = 'movie';
$DB_PASS = 'moviepass';

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  echo "DB connect error: " . $e->getMessage();
  exit;
}
?>
