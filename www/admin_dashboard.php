<?php
session_start();
require 'db.php';

// 驗證管理員身份 - 修正原本 if(isset) 就重定向自己的無限迴圈 bug
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin.php");
    exit;
}

// 統計資料
$totalClubs = $pdo->query("SELECT COUNT(*) FROM clubs")->fetchColumn();
$totalEvals = $pdo->query("SELECT COUNT(*) FROM evaluations")->fetchColumn();

// 各社團平均分數
$stmt = $pdo->query("
    SELECT c.club_no, c.name, COUNT(e.id) as eval_count, AVG(e.total_score) as avg_score
    FROM clubs c
    LEFT JOIN evaluations e ON e.target_club_id = c.id
    GROUP BY c.id
    ORDER BY avg_score DESC
");
$stats = $stmt->fetchAll();

// 詳細評分紀錄
$details = $pdo->query("
    SELECT ev.name as evaluator, c.club_no, c.name as target, e.total_score, e.created_at
    FROM evaluations e
    JOIN clubs c ON c.id = e.target_club_id
    JOIN clubs ev ON ev.id = e.evaluator_club_id
    ORDER BY e.created_at DESC LIMIT 100
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>管理者儀表板 - 社團評分系統</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ddd; padding:8px; text-align:center; }
        th { background:#2c3e50; color:white; }
        .stat-box { display:flex; gap:20px; margin:20px 0; }
        .stat { flex:1; background:white; padding:20px; border-radius:8px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        .stat strong { font-size:2em; color:#3498db; display:block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 管理者儀表板</h2>
        <p><a href="logout.php"><button>登出</button></a> <a href="dashboard.php"><button style="background:#95a5a6">返回評分頁</button></a></p>

        <div class="stat-box">
            <div class="stat"><strong><?= $totalClubs ?></strong>社團總數</div>
            <div class="stat"><strong><?= $totalEvals ?></strong>已提交評分</div>
            <div class="stat"><strong><?= $totalClubs > 1 ? ($totalEvals / ($totalClubs * ($totalClubs-1)) * 100) : 0 ?>%</strong>完成率</div>
        </div>

        <h3>各社團平均分數</h3>
        <table>
            <tr><th>社團編號</th><th>社團名稱</th><th>收到評分數</th><th>平均分</th></tr>
            <?php foreach ($stats as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['club_no']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['eval_count'] ?></td>
                <td><?= $row['avg_score'] ? number_format($row['avg_score'],1) : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3 style="margin-top:30px">最新 100 筆評分紀錄</h3>
        <table>
            <tr><th>評分者</th><th>被評社團</th><th>總分</th><th>時間</th></tr>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['evaluator']) ?></td>
                <td><?= htmlspecialchars($d['club_no'].' '.$d['target']) ?></td>
                <td><?= $d['total_score'] ?></td>
                <td><?= $d['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>