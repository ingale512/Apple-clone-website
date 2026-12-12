<?php
session_start(); include "db.php";
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit();}
$uid=(int)$_SESSION['user_id'];
$stmt=mysqli_prepare($conn,"SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt,"i",$uid); mysqli_stmt_execute($stmt); $result=mysqli_stmt_get_result($stmt);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Orders - Apple Clone</title><link rel="stylesheet" href="style.css"></head>
<body><?php include "navbar.php"; ?><section class="orders-section"><div class="section-heading"><p class="eyebrow">Account</p><h1>Your Orders</h1><p>Track your Apple Clone purchases.</p></div>
<?php if(mysqli_num_rows($result)): ?><div class="orders-list"><?php while($o=mysqli_fetch_assoc($result)): ?><div class="order-card"><div><p class="card-category">ORDER #<?php echo $o['id']; ?></p><h2>₹<?php echo number_format($o['total']); ?></h2><p><?php echo htmlspecialchars($o['created_at']); ?></p><p><?php echo htmlspecialchars($o['payment_method']); ?> · <?php echo htmlspecialchars($o['city']); ?></p></div><span class="status-badge"><?php echo htmlspecialchars($o['status']); ?></span><a class="product-btn" href="order_details.php?id=<?php echo $o['id']; ?>">View</a></div><?php endwhile; ?></div><?php else: ?><div class="empty-state"><h2>No orders yet.</h2><p>Your completed orders will appear here.</p><a class="product-btn" href="products.php">Start Shopping</a></div><?php endif; ?></section><?php include "footer.php"; ?></body></html>
