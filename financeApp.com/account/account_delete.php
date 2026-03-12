<?php
include 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare('DELETE FROM Account WHERE account_id = ?');
$stmt->execute([$id]);

header('Location: account_index.php');
?>
