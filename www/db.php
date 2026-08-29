<?php
// 支援 Railway / Render 等雲端環境變數，本地開發仍可用 localhost
$host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
$db   = getenv('DB_DATABASE') ?: getenv('MYSQLDATABASE') ?: 'club_evaluation';
$user = getenv('DB_USERNAME') ?: getenv('MYSQLUSER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: getenv('MYSQLPASSWORD') ?: '';
$port = getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: '3306';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  // 生產環境不要直接暴露錯誤細節
  if (getenv('APP_ENV') === 'production') {
    error_log("DB 連線失敗: " . $e->getMessage());
    exit("資料庫連線失敗，請聯繫管理員");
  }
  exit("資料庫連線失敗：" . $e->getMessage());
}
?>