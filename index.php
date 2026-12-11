<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beans &amp; Dreams | Home</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="home-page">

    <header class="site-header">

        <a href="index.php" class="brand">
            Beans &amp; Dreams
            <small>Coffee &amp; Pottery Studio</small>
        </a>

        <nav class="navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Café Menu</a>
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

        <section class="hero">

            <div class="hero-content">

                <p class="welcome">
                    Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!
                </p>

                <p class="tagline">SIP. CREATE. DREAM.</p>

                <h1>Where coffee meets creativity.</h1>

                <p>
                    A little coffee, a little clay,
                    and endless possibilities.
                    Discover a peaceful space to relax,
                    create and bring your dreams to life.
                </p>

                <div class="hero-buttons">
                    <a href="pottery.php" class="primary-btn">
                        Book an Experience
                    </a>

                    <a href="menu.php" class="secondary-btn">
                        Explore Our Menu
                    </a>
                </div>

            </div>

        </section>

        <section class="experiences">

            <p class="tagline">YOUR CREATIVE ESCAPE</p>

            <h2>More than just a coffee shop</h2>

            <p>
                Make memories, discover your creativity
                and enjoy every little moment.
            </p>

            <div class="experience-grid">

                <article class="experience-card">
                    <img src="images/coffee.jpg"
                         alt="Freshly prepared coffee">
                    <h3>Sip Your Dreams</h3>
                    <p>
                        Enjoy delicious coffee, refreshing
                        drinks and freshly prepared pastries.
                    </p>
                    <a href="menu.php">Explore Menu</a>
                </article>

                <article class="experience-card">
                    <img src="images/pottery.jpg"
                         alt="Handmade pottery">
                    <h3>Shape Your Dreams</h3>
                    <p>
                        Turn your imagination into beautiful
                        handmade ceramic creations.
                    </p>
                    <a href="pottery.php">Discover Pottery</a>
                </article>

                <article class="experience-card">
                    <img src="images/painting.jpg"
                         alt="Hand-painted ceramics">
                    <h3>Paint Your Dreams</h3>
                    <p>
                        Express yourself through colours,
                        patterns and personalized pottery.
                    </p>
                    <a href="pottery.php">Start Creating</a>
                </article>

            </div>

        </section>

    </main>

    <footer class="site-footer">
        <h3>Beans &amp; Dreams</h3>
        <p>Sip. Create. Dream.</p>
        <p>&copy; <?= date("Y") ?> Beans &amp; Dreams.
            All rights reserved.</p>
    </footer>

</body>
</html>