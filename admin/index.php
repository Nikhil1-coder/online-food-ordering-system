<?php
session_start(); require "../config.php";
if ($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST['status'],$_POST['order_id'])) {
    $status=$_POST['status']; $id=(int)$_POST['order_id'];
    $allowed=['Pending','Preparing','Out for Delivery','Delivered','Cancelled'];
    if(in_array($status,$allowed,true)){ $s=$conn->prepare("UPDATE orders SET status=? WHERE id=?"); $s->bind_param("si",$status,$id); $s->execute(); }
    header("Location: index.php"); exit;
}
$result=$conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin | Bigg Bite</title><link rel="stylesheet" href="../assets/style.css"></head>
<body><header><div class="nav"><a class="logo" href="../index.php">🍔 Bigg Bite Admin</a><a class="cart" href="../index.php">View Menu</a></div></header>
<main class="container"><div class="section-head"><h1>Manage Orders</h1><p>View incoming orders and update their status.</p></div>
<div class="admin-table"><div class="table-head"><span>Order</span><span>Customer</span><span>Total</span><span>Status</span><span>Update</span></div>
<?php while($o=$result->fetch_assoc()): ?><div class="table-row">
<span>#<?= $o['id'] ?><small><?= htmlspecialchars($o['created_at']) ?></small></span>
<span><?= htmlspecialchars($o['customer_name']) ?><small><?= htmlspecialchars($o['phone']) ?></small></span>
<span>₹<?= number_format($o['total_amount'],2) ?></span>
<span class="status"><?= htmlspecialchars($o['status']) ?></span>
<form method="post"><input type="hidden" name="order_id" value="<?= $o['id'] ?>"><select name="status">
<?php foreach(['Pending','Preparing','Out for Delivery','Delivered','Cancelled'] as $s): ?><option <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?>
</select><button>Save</button></form>
</div><?php endwhile; ?></div></main></body></html>