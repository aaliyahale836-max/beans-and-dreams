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
    <title>About Us | Beans &amp; Dreams</title>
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

        <section class="page-banner">
            <p class="tagline">GET TO KNOW US</p>
            <h1>Behind the Dreams</h1>
            <p>Every great creation begins with a little imagination.</p>
        </section>

        <section class="about-section">

            <img src="images/hero.jpg"
                 alt="Inside Beans and Dreams studio">

            <div class="about-content">

                <p class="tagline">OUR STORY</p>

                <h2>From little dreams to beautiful creations.</h2>

                <p>
                    Beans &amp; Dreams was created from the idea
                    that life deserves moments of peace,
                    creativity and connection.
                </p>

                <p>
                    We bring together the comforting experience
                    of a coffee shop and the joy of pottery making.
                    Whether you are enjoying your favourite drink,
                    shaping clay or painting a ceramic masterpiece,
                    our space is designed to inspire you.
                </p>

                <p>
                    You do not have to be an artist to create
                    something beautiful. All you need is a little
                    imagination and the courage to dream.
                </p>

                <a href="pottery.php" class="primary-btn">
                    Discover Our Studio
                </a>

            </div>

        </section>

        <section class="values-section">

            <h2>What We Believe In</h2>

            <div class="experience-grid">

                <article class="value-card">
                    <h3>Our Mission</h3>
                    <p>
                        To provide a welcoming space where
                        people can relax, connect and express
                        their creativity through coffee and pottery.
                    </p>
                </article>

                <article class="value-card">
                    <h3>Our Vision</h3>
                    <p>
                        To become a creative escape that
                        inspires people to explore their talents
                        and turn their dreams into reality.
                    </p>
                </article>

                <article class="value-card">
                    <h3>Our Values</h3>
                    <p>
                        Creativity, community, inclusivity,
                        relaxation and meaningful experiences.
                    </p>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>