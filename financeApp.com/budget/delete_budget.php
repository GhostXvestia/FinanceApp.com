<?php
include 'db.php';

$budget_id = $_GET['id'];

// Query untuk menghapus anggaran
$stmt = $pdo->prepare("DELETE FROM Budget WHERE budget_id = ?");
$stmt->execute([$budget_id]);

header("Location: budgets.php");
exit();
?>
