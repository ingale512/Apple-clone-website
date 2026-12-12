<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

if ($search !== '' && $category !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE category = ? AND (product_name LIKE ? OR description LIKE ?)");
    $like = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "sss", $category, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} elseif ($search !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE product_name LIKE ? OR description LIKE ?");
    $like = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} elseif ($category !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE category = ?");
    mysqli_stmt_bind_param($stmt, "s", $category);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Apple Clone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "navbar.php"; ?>

<section class="products-section">
    <div class="section-heading">
        <p class="eyebrow">Shop</p>
        <h1>Explore Products</h1>
        <p>Discover the Apple products you love.</p>
    </div>

    <div class="filter-links">
        <a href="products.php">All</a>
        <a href="products.php?category=iPhone">iPhone</a>
        <a href="products.php?category=iPad">iPad</a>
        <a href="products.php?category=Mac">Mac</a>
        <a href="products.php?category=Watch">Watch</a>
        <a href="products.php?category=AirPods">AirPods</a>
    </div>

    <div class="product-container">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($product = mysqli_fetch_assoc($result)) { ?>
                <article class="product-card">
                    <div class="product-image">
                        <img src="assets/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                    <p class="card-category"><?php echo htmlspecialchars($product['category']); ?></p>
                    <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <h3>₹<?php echo number_format($product['price']); ?></h3>
                    <div class="card-actions">
                        <a href="product_details.php?id=<?php echo (int)$product['id']; ?>" class="product-btn">View Details</a>
                        <a href="add_to_cart.php?id=<?php echo (int)$product['id']; ?>" class="outline-btn">Add to Bag</a><a href="toggle_wishlist.php?id=<?php echo (int)$product['id']; ?>" class="heart-btn">♡</a>
                    </div>
                </article>
            <?php } ?>
        <?php } else { ?>
            <div class="empty-state"><h2>No products found</h2><p>Try another search or category.</p><a href="products.php" class="product-btn">View All Products</a></div>
        <?php } ?>
    </div>
</section>

<?php include "footer.php"; ?>
</body>
</html>
