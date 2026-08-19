<?php
session_start();
require "config.php";
$id = (int)($_POST['item_id'] ?? 0);
$stmt = $conn->prepare("SELECT id FROM menu_items WHERE id = ? AND available = 1");
$stmt->bind_param("i", $id);
$stmt->execute();
if ($stmt->get_result()->num_rows) {
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}
header("Location: index.php");
exit;