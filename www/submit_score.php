<?php
session_start();
require 'db.php';
$fields = ['org','plan','data','host','join_act','finance','service','legacy'];
$total = 0;
foreach ($fields as $f) {
  $scores[$f] = intval($_POST[$f]);
  $total += $scores[$f];
}
$stmt = $pdo->prepare("REPLACE INTO evaluations (
  evaluator_club_id, target_club_id,
  org, plan, data, host, join_act, finance, service, legacy,
  total_score, comment
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
  $_SESSION['club_id'], $_POST['target_id'],
  $scores['org'], $scores['plan'], $scores['data'],
  $scores['host'], $scores['join_act'], $scores['finance'],
  $scores['service'], $scores['legacy'],
  $total, $_POST['comment']
]);
header("Location: dashboard.php");
?>