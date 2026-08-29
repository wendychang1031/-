<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <title>社團評分系統登入</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
  <div class="container mt-5">
    <div class="login-box p-5 shadow rounded bg-white">
      <h2 class="mb-4"><i class="bi bi-clipboard"></i> 社團評分系統登入</h2>
      <form method="POST" action="login.php">
        <div class="mb-3">
          <label for="username" class="form-label">帳號：</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">密碼：</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">登入</button>
        <div class="mt-3 text-end">
          <a href="admin.php" class="btn btn-sm btn-outline-secondary">管理員登入</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
