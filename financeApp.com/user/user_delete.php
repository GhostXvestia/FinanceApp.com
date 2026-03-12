<?php
include 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare('DELETE FROM User WHERE user_id = ?');
$stmt->execute([$id]);

header('Location: user_index.php');
?>
