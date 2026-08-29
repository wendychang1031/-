<?php
session_start();
include 'db.php';

// 檢查是否已登入
if (!isset($_SESSION['club_id'])) {
    header("Location: login.php");
    exit;
}

$current_id = $_SESSION['club_id'];

// 取得登入社團名稱
$stmt = $pdo->prepare("SELECT name FROM clubs WHERE id = ?");
$stmt->execute([$current_id]);
$myClub = $stmt->fetch();

// 取得所有其他社團
$stmt = $pdo->prepare("SELECT id, club_no, name FROM clubs WHERE id != ?");
$stmt->execute([$current_id]);
$clubs = $stmt->fetchAll();

// 取得已評分內容（target_club_id, total_score）
$stmt = $pdo->prepare("SELECT target_club_id, total_score FROM evaluations WHERE evaluator_club_id = ?");
$stmt->execute([$current_id]);
$scored = [];
foreach ($stmt->fetchAll() as $row) {
    $scored[$row['target_club_id']] = $row['total_score'];
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <title>社團互評評分</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>📋 歡迎 <strong><?= htmlspecialchars($myClub['name']) ?></strong>，以下是您可評分的社團：</h2>

    <table>
      <thead>
        <tr>
          <th>社團名稱</th>
          <th>狀態</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clubs as $club): 
            $clubId = $club['id'];
            $clubName = htmlspecialchars($club['club_no'] . ' ' . $club['name']);
        ?>
          <tr>
            <td><?= $clubName ?></td>
            <td>
              <?php if (isset($scored[$clubId])): ?>
                ✅ 已評（<?= $scored[$clubId] ?> 分）
              <?php else: ?>
                ❌ 未評
              <?php endif; ?>
            </td>
            <td>
              <?php if (isset($scored[$clubId])): ?>
                已完成
              <?php else: ?>
                <a href="evaluate.php?id=<?= $clubId ?>"><button>前往評分</button></a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (count($scored) === count($clubs)): ?>
      <form action="thankyou.php" method="post" style="margin-top: 20px;">
        <button type="submit" class="submit-final">✅ 完成送出</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
