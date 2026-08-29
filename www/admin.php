<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';

    if ($user === 'admin' && $pass === '1234') {
        $_SESSION['admin'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <title>管理者登入</title>
  <style>
    body {
      font-family: 'Microsoft JhengHei', sans-serif;
      background: #f4f4f8;
      padding: 40px;
    }
    form {
      background: white;
      padding: 20px;
      width: 300px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input {
      width: 100%;
      margin-bottom: 10px;
      padding: 5px;
    }
    .error {
      color: red;
    }
  </style>
</head>
<body>
  <h2>管理者登入</h2>
  <form method="post">
    <?php if (!empty($error)) echo "<p class='error'>{$error}</p>"; ?>
    帳號：<input type="text" name="user" required><br>
    密碼：<input type="password" name="pass" required><br>
    <button type="submit">登入</button>
  </form>
</body>
</html>
