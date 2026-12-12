<?php
session_start(); include "db.php";
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit();}
$id=(int)($_GET['id']??0);$uid=(int)$_SESSION['user_id'];
$stmt=mysqli_prepare($conn,"SELECT * FROM orders WHERE id=? AND user_id=?");mysqli_stmt_bind_param($stmt,"ii",$id,$uid);mysqli_stmt_execute($stmt);$order=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$order){header("Location: orders.php");exit();}
$stmt=mysqli_prepare($conn,"SELECT * FROM order_items WHERE order_id=?");mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);$items=mysqli_stmt_get_result($stmt);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Order #<?php echo $id; ?></title><link rel="stylesheet" href="style.css"></head>
<body><?php include "navbar.php"; ?><section class="order-details-section"><div class="section-heading"><p class="eyebrow">Order #<?php echo $id; ?></p><h1>Order details.</h1><p><?php echo htmlspecialchars($order['created_at']); ?> · <?php echo htmlspecialchars($order['status']); ?></p></div><div class="order-detail-box"><?php while($item=mysqli_fetch_assoc($items)): ?><div class="summary-row"><span><?php echo htmlspecialchars($item['product_name']); ?> × <?php echo $item['quantity']; ?></span><strong>₹<?php echo number_format($item['subtotal']); ?></strong></div><?php endwhile; ?><hr><div class="summary-total"><span>Total</span><strong>₹<?php echo number_format($order['total']); ?></strong></div><div class="address-box"><strong>Delivery Address</strong><p><?php echo htmlspecialchars($order['customer_name']); ?><br><?php echo nl2br(htmlspecialchars($order['address'])); ?><br><?php echo htmlspecialchars($order['city']); ?> - <?php echo htmlspecialchars($order['pincode']); ?><br>Phone: <?php echo htmlspecialchars($order['phone']); ?></p></div></div><a class="back-link" href="orders.php">← Back to Orders</a></section><?php include "footer.php"; ?></body></html>
