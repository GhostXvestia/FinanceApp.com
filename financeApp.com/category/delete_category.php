<?php
include 'db.php';

$category_id = $_GET['id'];

// Query untuk menghapus kategori
$stmt = $pdo->prepare("DELETE FROM Category WHERE category_id = ?");
$stmt->execute([$category_id]);

header("Location: categories.php");
exit();
?>
