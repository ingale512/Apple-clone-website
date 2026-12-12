<?php

session_start();

include "db.php";

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

if (!isset($_GET['id'])) {

    header("Location: products.php");
    exit();

}

$id = intval($_GET['id']);

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM products WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: products.php");
    exit();

}

$product = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($product['product_name']); ?>
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<?php include "navbar.php"; ?>


<section class="details-section">

    <div class="details-image">

        <img
            src="assets/<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['product_name']); ?>"
        >

    </div>


    <div class="details-content">

        <p class="category-name">

            <?php
            echo htmlspecialchars($product['category']);
            ?>

        </p>

        <h1>

            <?php
            echo htmlspecialchars($product['product_name']);
            ?>

        </h1>

        <p>

            <?php
            echo htmlspecialchars($product['description']);
            ?>

        </p>

        <h2>

            ₹<?php
            echo number_format($product['price']);
            ?>

        </h2>

        <a class="buy-btn" href="add_to_cart.php?id=<?php echo (int)$product['id']; ?>">
            Add to Bag
        </a>
        <a class="buy-btn secondary-btn" href="toggle_wishlist.php?id=<?php echo (int)$product['id']; ?>">♡ Wishlist</a>
        <a class="buy-btn secondary-btn" href="cart.php">
            View Bag
        </a>

        <br><br>

        <a href="products.php"
           class="back-link">

            ← Back to Products

        </a>

    </div>

</section>


<?php include "footer.php"; ?>

</body>

</html>