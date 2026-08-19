<?php
session_start();
require "config.php";
$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header("Location: index.php"); exit; }
$ids = implode(",", array_map("intval", array_keys($cart)));
$result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
$items=[]; $total=0;
while($row=$result->fetch_assoc()){ $row['qty']=$cart[$row['id']]; $total += $row['qty']*$row['price']; $items[]=$row; }
$error="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name=trim($_POST['customer_name']??"");
    $phone=trim($_POST['phone']??"");
    $address=trim($_POST['address']??"");
    if($name && $phone && $address){
        $stmt=$conn->prepare("INSERT INTO orders (customer_name, phone, address, total_amount, status) VALUES (?,?,?,?, 'Pending')");
        $stmt->bind_param("sssd",$name,$phone,$address,$total);
        $stmt->execute(); $orderId=$stmt->insert_id;
        $line=$conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?,?,?,?)");
        foreach($items as $item){ $line->bind_param("iiid",$orderId,$item['id'],$item['qty'],$item['price']); $line->execute(); }
        unset($_SESSION['cart']);
        header("Location: order_success.php?id=".$orderId); exit;
    } else $error="Please fill all fields.";
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | Bigg Bite</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header><div class="nav"><a class="logo" href="index.php">🍔 Bigg Bite</a><a class="cart" href="cart.php">← Cart</a></div></header>
<main class="container narrow"><div class="section-head"><h1>Checkout</h1><p>Enter delivery details.</p></div>
<?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form class="form-card" method="post">
<label>Name<input name="customer_name" required></label>
<label>Phone<input name="phone" required></label>
<label>Delivery Address<textarea name="address" rows="4" required></textarea></label>
<div class="total"><span>Order Total</span><strong>₹<?= number_format($total,2) ?></strong></div>
<button class="button full" type="submit">Place Order</button>
</form></main></body></html>