<nav class="navbar">
<a class="nav-logo" href="index.php"></a>
<ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="products.php">Products</a></li>
    <li><a href="orders.php">Orders</a></li>
    <li><a href="profile.php">Profile</a></li>
    <li><a href="contact.php">Contact</a></li>
</ul>
<div class="nav-right">
<form class="nav-search" method="get" action="products.php"><input type="search" name="search" placeholder="Search"></form>
<a href="orders.php">Orders</a>
<a href="profile.php">Profile</a>
<a href="cart.php" class="bag-link">Bag (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
<span>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
<a href="logout.php">Logout</a>
</div>
</nav>
