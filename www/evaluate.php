<?php
include 'db.php';
session_start();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "無效的社團 ID";
    exit;
}

$stmt = $pdo->prepare("SELECT club_no, name FROM clubs WHERE id = ?");
$stmt->execute([$id]);
$club = $stmt->fetch();

if (!$club) {
    echo "找不到該社團";
    exit;
}

// 表單處理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scores = [
        'org' => (int)$_POST['org'],
        'plan' => (int)$_POST['plan'],
        'data' => (int)$_POST['data'],
        'host' => (int)$_POST['host'],
        'join_act' => (int)$_POST['join_act'],
        'finance' => (int)$_POST['finance'],
        'service' => (int)$_POST['service'],
        'legacy' => (int)$_POST['legacy']
    ];
    $total = array_sum($scores);
    $evaluator_id = $_SESSION['club_id'] ?? 0;

    $stmt = $pdo->prepare("REPLACE INTO evaluations
        (evaluator_club_id, target_club_id, org, plan, data, host, join_act, finance, service, legacy, total_score)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $evaluator_id, $id,
        $scores['org'], $scores['plan'], $scores['data'], $scores['host'],
        $scores['join_act'], $scores['finance'], $scores['service'], $scores['legacy'],
        $total
    ]);

    echo "<script>alert('評分成功！即將返回總覽頁');window.location.href='thankyou.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <title>📁 書面評分</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h3 class="mb-4">📁 書面資料評分：<?= htmlspecialchars($club['club_no']) ?> <?= htmlspecialchars($club['name']) ?></h3>
    <div class="score-wrapper">
      <div class="left">
        <h4>📋 評分說明</h4>
        <ul>
          <li><strong>組織健全性（10%）</strong><br>包含社團章程、幹部制度、組織架構、交接制度、社員名冊。</li>
          <li><strong>年度計畫（10%）</strong><br>活動目標明確、年度行事曆、具創意與實施策略。</li>
          <li><strong>資料保存與管理（10%）</strong><br>活動記錄、簽到資料、E化歸檔情形。</li>
          <li><strong>主辦活動成果（20%）</strong><br>企劃完整、宣傳有效、成果報告及反思記錄。</li>
          <li><strong>參與活動成果（15%）</strong><br>校內外參與紀錄、得獎或作品、參與比例。</li>
          <li><strong>財務與設備管理（10%）</strong><br>經費來源與用途記錄、物品借還與管理。</li>
          <li><strong>服務學習與效益（15%）</strong><br>志工活動、社區服務、國際參與、社會影響。</li>
          <li><strong>延續性（5%）</strong><br>社團傳承、精神、願景與交接流程。</li>
        </ul>
      </div>

      <div class="right">
        <form method="post" action="?id=<?= urlencode($id) ?>">
          <?php
          $criteria = [
            'org' => ['label' => '組織健全性', 'max' => 10],
            'plan' => ['label' => '年度計畫', 'max' => 10],
            'data' => ['label' => '資料保存與管理', 'max' => 10],
            'host' => ['label' => '主辦活動成果', 'max' => 20],
            'join_act' => ['label' => '參與活動成果', 'max' => 15],
            'finance' => ['label' => '財務與設備管理', 'max' => 10],
            'service' => ['label' => '服務學習與正向效益', 'max' => 15],
            'legacy' => ['label' => '延續性', 'max' => 5],
          ];

          foreach ($criteria as $name => $item) {
            echo "<label>{$item['label']}（最高 {$item['max']} 分）：
                    <input type='number' name='{$name}' class='score-input' max='{$item['max']}' min='0' required data-max='{$item['max']}' />
                    <span class='warning'></span>
                  </label>";
          }
          ?>
          <div class="total">總分：<span id="total">0</span> / 100</div>
          <button type="submit">提交評分</button>
        </form>
      </div>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>
