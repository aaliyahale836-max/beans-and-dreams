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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
<section class="container py-4 text-center">

    <h2>Discover Your Next Experience</h2>

    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

        <a href="menu.php"
           class="btn btn-outline-dark"
           data-bs-toggle="tooltip"
           data-bs-title="Explore our delicious drinks and treats">
            Explore Our Menu
        </a>

        <a href="pottery.php"
           class="btn btn-outline-dark"
           data-bs-toggle="tooltip"
           data-bs-title="Create your own pottery masterpiece">
            Book Pottery
        </a>

        <a href="contact.php"
           class="btn btn-outline-dark"
           data-bs-toggle="tooltip"
           data-bs-title="Get in touch with our team">
            Contact Us
        </a>

    </div>

</section>
    <footer class="site-footer">
        <h3>Beans &amp; Dreams</h3>
        <p>Sip. Create. Dream.</p>
        <p>&copy; <?= date("Y") ?> Beans &amp; Dreams.
            All rights reserved.</p>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>