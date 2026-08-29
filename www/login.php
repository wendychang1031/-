<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM clubs WHERE username = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);
$club = $stmt->fetch();

if ($club && password_verify($password, $club['password'])) {
    $_SESSION['club_id'] = $club['id'];
    $_SESSION['club_name'] = $club['name'];
    header("Location: dashboard.php");
} else {
    echo "登入失敗！<a href='index.php'>重新登入</a>";
}
?>