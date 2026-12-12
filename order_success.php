<?php
session_start();
include "db.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$id=(int)($_GET['id']??0); $uid=(int)$_SESSION['user_id'];
$stmt=mysqli_prepare($conn,"SELECT id,total,status,created_at FROM orders WHERE id=? AND user_id=?");
mysqli_stmt_bind_param($stmt,"ii",$id,$uid); mysqli_stmt_execute($stmt);
$order=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$order){header("Location: orders.php");exit();}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Order Placed - Apple Clone</title><link rel="stylesheet" href="style.css"></head>
<body><?php include "navbar.php"; ?><section class="success-page"><div class="success-card"><div class="success-icon">✓</div><p class="eyebrow">Thank you</p><h1>Order placed.</h1><p>Your order #<?php echo $order['id']; ?> has been placed successfully.</p><div class="success-details"><span>Status</span><strong><?php echo htmlspecialchars($order['status']); ?></strong><span>Total</span><strong>₹<?php echo number_format($order['total']); ?></strong></div><a class="product-btn" href="orders.php">View Orders</a><a class="outline-btn" href="products.php">Continue Shopping</a></div></section><?php include "footer.php"; ?></body></html>
