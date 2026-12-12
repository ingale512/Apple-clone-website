<?php
session_start();
include "db.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header("Location: cart.php"); exit(); }

$ids = array_map('intval', array_keys($cart));
$idList = implode(',', $ids);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($idList)");
$items=[]; $total=0;
while($row=mysqli_fetch_assoc($result)){
    $row['qty']=(int)($cart[$row['id']]??0);
    $row['subtotal']=$row['price']*$row['qty'];
    $total += $row['subtotal'];
    $items[]=$row;
}
$message=""; $user_id=(int)$_SESSION['user_id'];
$u=mysqli_prepare($conn,"SELECT name,email FROM users WHERE id=?");
mysqli_stmt_bind_param($u,"i",$user_id); mysqli_stmt_execute($u);
$user=mysqli_fetch_assoc(mysqli_stmt_get_result($u));

if(isset($_POST['place_order'])){
    $name=trim($_POST['customer_name']??'');
    $phone=trim($_POST['phone']??'');
    $address=trim($_POST['address']??'');
    $city=trim($_POST['city']??'');
    $pincode=trim($_POST['pincode']??'');
    $payment=trim($_POST['payment_method']??'');
    if($name===''||$phone===''||$address===''||$city===''||$pincode===''||$payment===''){
        $message="Please fill all checkout details.";
    } else {
        mysqli_begin_transaction($conn);
        try {
            $stmt=mysqli_prepare($conn,"INSERT INTO orders(user_id,customer_name,phone,address,city,pincode,payment_method,total,status) VALUES(?,?,?,?,?,?,?,?,?)");
            $status="Placed";
            mysqli_stmt_bind_param($stmt,"issssssds",$user_id,$name,$phone,$address,$city,$pincode,$payment,$total,$status);
            mysqli_stmt_execute($stmt);
            $order_id=mysqli_insert_id($conn);
            $itemStmt=mysqli_prepare($conn,"INSERT INTO order_items(order_id,product_id,product_name,price,quantity,subtotal) VALUES(?,?,?,?,?,?)");
            foreach($items as $item){
                $pid=(int)$item['id']; $pn=$item['product_name']; $price=(float)$item['price']; $qty=(int)$item['qty']; $sub=(float)$item['subtotal'];
                mysqli_stmt_bind_param($itemStmt,"iisdid",$order_id,$pid,$pn,$price,$qty,$sub);
                mysqli_stmt_execute($itemStmt);
            }
            mysqli_commit($conn);
            $_SESSION['cart']=[];
            header("Location: order_success.php?id=".$order_id); exit();
        } catch(Throwable $e) {
            mysqli_rollback($conn);
            $message="Order could not be placed. Please try again.";
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Checkout - Apple Clone</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "navbar.php"; ?>
<section class="checkout-section"><div class="checkout-grid">
<div class="form-box"><p class="eyebrow">Secure Checkout</p><h1>Complete your order.</h1>
<?php if($message): ?><div class="error"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<form method="post">
<label>Full Name</label><input name="customer_name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
<label>Phone</label><input name="phone" type="tel" pattern="[0-9+\-\s]{10,15}" required>
<label>Address</label><textarea name="address" required></textarea>
<div class="two-inputs"><div><label>City</label><input name="city" required></div><div><label>PIN Code</label><input name="pincode" required></div></div>
<label>Payment Method</label><select name="payment_method" required><option value="">Select</option><option>Cash on Delivery</option><option>UPI</option><option>Credit / Debit Card</option></select>
<button class="send-btn" name="place_order">Place Order · ₹<?php echo number_format($total); ?></button>
</form></div>
<div class="order-summary"><h2>Order Summary</h2><?php foreach($items as $item): ?><div class="summary-row"><span><?php echo htmlspecialchars($item['product_name']); ?> × <?php echo $item['qty']; ?></span><strong>₹<?php echo number_format($item['subtotal']); ?></strong></div><?php endforeach; ?><hr><div class="summary-total"><span>Total</span><strong>₹<?php echo number_format($total); ?></strong></div></div>
</div></section>
<?php include "footer.php"; ?>
</body></html>
