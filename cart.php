<?php
session_start();
require "config.php";
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if ($cart) {
    $ids = implode(",", array_map("intval", array_keys($cart)));
    $result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['qty'] = $cart[$row['id']];
        $row['subtotal'] = $row['qty'] * $row['price'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart | Bigg Bite</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header><div class="nav"><a class="logo" href="index.php">🍔 Bigg Bite</a><a class="cart" href="index.php">← Menu</a></div></header>
<main class="container narrow">
<div class="section-head"><h1>Your Cart</h1><p>Review your items before checkout.</p></div>
<?php if (!$items): ?>
<div class="empty"><h2>Your cart is empty</h2><a class="button" href="index.php">Browse Menu</a></div>
<?php else: ?>
<div class="cart-list">
<?php foreach($items as $item): ?>
<div class="cart-row"><div class="food-icon small"><?= htmlspecialchars($item['emoji']) ?></div><div class="grow"><h3><?= htmlspecialchars($item['name']) ?></h3><p>₹<?= number_format($item['price'],2) ?> × <?= $item['qty'] ?></p></div><strong>₹<?= number_format($item['subtotal'],2) ?></strong></div>
<?php endforeach; ?>
</div>
<div class="total"><span>Total</span><strong>₹<?= number_format($total,2) ?></strong></div>
<a class="button full" href="checkout.php">Proceed to Checkout</a>
<?php endif; ?>
</main></body></html>