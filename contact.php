<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require "includes/db.php";

$error = "";
$success = isset($_GET["sent"])
    ? "Thank you! Your message was sent successfully."
    : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        empty($name) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($subject) ||
        empty($message) ||
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($subject) > 150 ||
        strlen($message) > 2000
    ) {

        $error = "Please complete all fields correctly.";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO messages
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $email,
            $subject,
            $message
        ]);

        header("Location: contact.php?sent=1#contact-form");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Beans &amp; Dreams</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
<</head>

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

        <p class="tagline">LET'S CONNECT</p>

        <h1>We'd Love to Hear From You</h1>

        <p>Every beautiful dream begins with a conversation.</p>

    </section>

    <section class="contact-intro">

        <h2>Let's Make Something Beautiful Together</h2>

        <p>
            Have a question about our café, pottery experiences,
            private events or group bookings?
            Get in touch with us!
        </p>

    </section>

    <section class="contact-container">

        <div class="contact-details">

            <h2>Visit Our Studio</h2>

            <h3>Location</h3>

            <p>St. George's, Grenada</p>
            <p>
    <a href="https://www.puregrenada.com/"
       target="_blank"
       rel="noopener noreferrer">
        Explore Beautiful Grenada
    </a>
</p>

            <h3>Email</h3>

            <p>liyah@beansanddreams.com</p>

            <h3>Opening Hours</h3>

            <p>Monday – Friday</p>

            <p>8:00 AM – 6:00 PM</p>

            <p>Saturday</p>

            <p>9:00 AM – 7:00 PM</p>

            <p>Sunday</p>

            <p>10:00 AM – 4:00 PM</p>

            <h3>Special Occasions</h3>

            <p>
                Celebrate birthdays, date nights,
                group outings and private events with us.
            </p>

            <img src="images/coffee.jpg"
                alt="Coffee at Beans and Dreams">

        </div>

        <div class="contact-form" id="contact-form">

            <h2>Send Us a Message</h2>

            <p>We look forward to hearing from you.</p>

            <?php if ($error): ?>

                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <?php if ($success): ?>

                <p class="success">
                    <?= htmlspecialchars($success) ?>
                </p>

            <?php endif; ?>

            <form method="POST" action="contact.php#contact-form">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <label for="name">Full Name</label>

                <input type="text"
                    name="name"
                    id="name"
                    maxlength="100"
                    placeholder="Enter your full name"
                    value="<?= htmlspecialchars($_POST["name"] ?? $_SESSION["user_name"] ?? "") ?>"
                    required>

                <label for="email">Email Address</label>

                <input type="email"
                    name="email"
                    id="email"
                    maxlength="150"
                    placeholder="Enter your email address"
                    value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                    required>

                <label for="subject">Subject</label>

                <select name="subject" id="subject" required>

                    <option value="">Select a subject</option>

                    <?php
                    $subjects = [
                        "General Enquiry",
                        "Cafe Menu",
                        "Pottery Booking",
                        "Private Event",
                        "Group Booking",
                        "Feedback",
                        "Other"
                    ];

                    foreach ($subjects as $subjectOption):
                    ?>

                        <option value="<?= htmlspecialchars($subjectOption) ?>"
                            <?= ($_POST["subject"] ?? "") === $subjectOption
                                ? "selected" : "" ?>>

                            <?= htmlspecialchars($subjectOption) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="message">Your Message</label>

                <textarea name="message"
                    id="message"
                    rows="6"
                    maxlength="2000"
                    placeholder="Tell us how we can help..."
                    required><?= htmlspecialchars($_POST["message"] ?? "") ?></textarea>

                <p class="character-count">
                    <span id="count">0</span>/2000 characters
                </p>

                <button type="submit">Send Message</button>

            </form>

        </div>

    </section>

    <section class="contact-ending">

        <h2>Come for the Coffee. Stay for the Creativity.</h2>

        <p>
            Your next beautiful creation is waiting for you.
        </p>

        <a href="pottery.php" class="primary-btn">
            Book an Experience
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

<script>

    const message = document.getElementById("message");
    const count = document.getElementById("count");

    function updateCount() {
        count.textContent = message.value.length;
    }

    message.addEventListener("input", updateCount);

    updateCount();

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>