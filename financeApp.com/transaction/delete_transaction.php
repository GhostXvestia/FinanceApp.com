<?php
include 'db.php';

$transaction_id = $_GET['id'];

// Query untuk menghapus transaksi
$stmt = $pdo->prepare("DELETE FROM Transaction WHERE transaction_id = ?");
$stmt->execute([$transaction_id]);

header("Location: transactions.php");
exit();
?>
