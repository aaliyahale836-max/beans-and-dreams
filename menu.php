<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$menu = [
    "Coffee & Hot Drinks" => [
        ["Espresso", "A rich shot of espresso.", 6],
        ["Americano", "Espresso with hot water.", 8],
        ["Cappuccino", "Espresso with creamy milk foam.", 10],
        ["Daydream Latte", "Vanilla latte with steamed milk.", 12],
        ["Hot Chocolate", "Warm and creamy chocolate.", 10]
    ],

    "Cold Drinks" => [
        ["Iced Coffee", "Fresh coffee served over ice.", 10],
        ["Caramel Cloud", "Iced coffee with caramel and milk.", 15],
        ["Lavender Dreams", "Refreshing lavender lemonade.", 12],
        ["Strawberry Milkshake", "Creamy strawberry milkshake.", 14],
        ["Tropical Smoothie", "A refreshing blend of tropical fruits.", 15]
    ],

    "Breakfast & Light Bites" => [
        ["Pancakes", "Fluffy pancakes served with syrup.", 15],
        ["Breakfast Sandwich", "Egg and cheese on toasted bread.", 15],
        ["Chicken Sandwich", "Seasoned chicken with fresh vegetables.", 18],
        ["Grilled Cheese", "Toasted bread with melted cheese.", 12],
        ["Chicken Wrap", "Chicken with vegetables and creamy dressing.", 20]
    ],

    "Pastries & Desserts" => [
        ["Butter Croissant", "Freshly baked buttery croissant.", 8],
        ["Blueberry Muffin", "Soft muffin with blueberries.", 8],
        ["Chocolate Chip Cookie", "Freshly baked chocolate chip cookie.", 5],
        ["Cinnamon Roll", "Soft cinnamon roll with sweet icing.", 9],
        ["Sweet Escape Cheesecake", "Creamy strawberry cheesecake.", 15]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Menu | Beans &amp; Dreams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>  
<body>

<header class="site-header">

    <a href="index.php" class="brand">
        Beans &amp; Dreams
        <small>Coffee &amp; Pottery Studio</small>
    </a>

    <nav class="navigation">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="menu.php" aria-current="page">Café Menu</a>
        <a href="pottery.php">Pottery Studio</a>
        <a href="contact.php">Contact</a>

        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
            <button type="submit">Log Out</button>
        </form>
    </nav>

</header>

<main>

    <section class="page-banner">
        <p class="tagline">A TASTE OF HAPPINESS</p>
        <h1>Sip Your Dreams</h1>
        <p>Every sip is a little moment of magic.</p>
    </section>

    <section class="menu-intro">

        <img src="images/coffee.jpg"
             alt="Freshly prepared coffee at Beans and Dreams">

        <h2>Made with love, served with dreams.</h2>

        <p>
            From your favourite morning coffee to delicious
            pastries and light bites, there is something
            for everyone at Beans &amp; Dreams.
        </p>

        <p>
            Enjoy something delicious while creating
            your next pottery masterpiece.
        </p>

        <p><strong>All prices are in Eastern Caribbean dollars.</strong></p>

    </section>

    <section class="menu-container">

        <?php foreach ($menu as $category => $items): ?>

            <div class="menu-category">

                <h2><?= htmlspecialchars($category) ?></h2>

                <?php foreach ($items as $item): ?>

                    <article class="menu-item">

                        <div>
                            <h3><?= htmlspecialchars($item[0]) ?></h3>
                            <p><?= htmlspecialchars($item[1]) ?></p>
                        </div>

                        <span class="menu-price">
                            EC$<?= number_format($item[2], 2) ?>
                        </span>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    </section>

    <section class="menu-ending">

        <p class="tagline">COFFEE, CLAY &amp; CREATIVITY</p>

        <h2>Good coffee. Beautiful creations.</h2>

        <p>
            Make your visit even more special
            with one of our pottery experiences.
        </p>

        <a href="pottery.php" class="primary-btn">
            Book a Pottery Session
        </a>

    </section>

</main>

<footer class="site-footer">

    <h3>Beans &amp; Dreams</h3>

    <p>Sip. Create. Dream.</p>

    <p>
        &copy; <?= date("Y") ?> Beans &amp; Dreams.
        All rights reserved.
    </p>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>