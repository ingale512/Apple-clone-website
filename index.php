<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Apple Clone - Home</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<?php include "navbar.php"; ?>



<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <p class="small-title">
            New
        </p>

        <h1>
            iPhone
        </h1>

        <h2>
            The future is here.
        </h2>

        <p>
            Discover the latest Apple products.
        </p>

        <a href="products.php"
           class="learn-btn">

            Explore Products

        </a>

    </div>

</section>


<!-- PRODUCT CATEGORIES -->

<section class="categories">

    <h2>
        Explore Apple Products
    </h2>

    <div class="category-grid">

        <a href="products.php?category=iPhone"
           class="category-card">

            <div class="category-icon">📱</div>

            <h3>iPhone</h3>

            <p>Powerful. Beautiful. Amazing.</p>

        </a>


        <a href="products.php?category=iPad"
           class="category-card">

            <div class="category-icon">▣</div>

            <h3>iPad</h3>

            <p>Powerful and versatile.</p>

        </a>


        <a href="products.php?category=Mac"
           class="category-card">

            <div class="category-icon">💻</div>

            <h3>Mac</h3>

            <p>Think different.</p>

        </a>


        <a href="products.php?category=Watch"
           class="category-card">

            <div class="category-icon">⌚</div>

            <h3>Apple Watch</h3>

            <p>Healthy. Connected. Active.</p>

        </a>


        <a href="products.php?category=AirPods"
           class="category-card">

            <div class="category-icon">🎧</div>

            <h3>AirPods</h3>

            <p>Magic in your ears.</p>

        </a>

    </div>

</section>


<!-- FEATURED -->
<section class="featured-section">
    <div class="section-heading">
        <p class="eyebrow">The latest</p>
        <h2>Designed to be loved.</h2>
        <p>Powerful technology. Beautiful design. An experience that feels effortless.</p>
    </div>
    <div class="feature-grid">
        <a href="products.php?category=iPhone" class="feature-card feature-iphone">
            <div><p>iPhone</p><h3>Love at first touch.</h3><span>Shop iPhone →</span></div>
            <img src="assets/iphone.jpg" alt="iPhone">
        </a>
        <a href="products.php?category=Mac" class="feature-card feature-mac">
            <div><p>Mac</p><h3>Think. Create. Do more.</h3><span>Shop Mac →</span></div>
            <img src="assets/mac.jpg" alt="Mac">
        </a>
        <a href="products.php?category=Watch" class="feature-card feature-watch">
            <div><p>Apple Watch</p><h3>More active. More connected.</h3><span>Shop Watch →</span></div>
            <img src="assets/watch.jpg" alt="Apple Watch">
        </a>
    </div>
</section>

<!-- WELCOME -->

<section class="home-section">

    <h2>
        Welcome to Apple Clone
    </h2>

    <p>
        Explore iPhone, iPad, Mac, Apple Watch and AirPods.
    </p>

    <a href="products.php"
       class="blue-link">

        View All Products →

    </a>

</section>


<?php include "footer.php"; ?>

</body>

</html>