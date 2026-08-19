<?php
session_start();
require "config.php";
$result = $conn->query("SELECT * FROM menu_items WHERE available = 1 ORDER BY category, id");
$cartCount = 0;
foreach ($_SESSION['cart'] ?? [] as $qty) $cartCount += $qty;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bigg Bite | Online Food Ordering</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <div class="nav">
    <a class="logo" href="index.php">🍔 Bigg Bite</a>
    <a class="cart" href="cart.php">Cart (<span><?= $cartCount ?></span>)</a>
  </div>
</header>
<main class="container">
  <section class="hero">
    <div><p class="eyebrow">ONLINE FOOD ORDERING</p><h1>Good food.<br>Simple ordering.</h1><p>Browse the menu, add your favourites and place your order.</p></div>
  </section>
  <div class="section-head"><h2>Menu</h2><p>Fresh favourites for every craving.</p></div>
  <div class="menu-grid">
  <?php while($item = $result->fetch_assoc()): ?>
    <article class="card">
      <div class="food-icon"><?= htmlspecialchars($item['emoji']) ?></div>
      <div class="card-body">
        <span class="category"><?= htmlspecialchars($item['category']) ?></span>
        <h3><?= htmlspecialchars($item['name']) ?></h3>
        <p><?= htmlspecialchars($item['description']) ?></p>
        <div class="card-bottom">
          <strong>₹<?= number_format($item['price'], 2) ?></strong>
          <form method="post" action="add_to_cart.php">
            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
            <button>Add +</button>
          </form>
        </div>
      </div>
    </article>
  <?php endwhile; ?>
  </div>
</main>
</body></html>