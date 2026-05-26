<?php
require_once '../includes/db.php';

$titel = "Nieuwe titel";
$id = 1;

$stmt = $pdo->prepare("UPDATE items SET titel = ? WHERE id = ?");
$stmt->execute([$titel, $id]);

echo "Item succesvol bijgewerkt.";
?>