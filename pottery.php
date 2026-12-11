<?php
session_start();

date_default_timezone_set("America/Grenada");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require "includes/db.php";

$userId = $_SESSION["user_id"];
$error = "";

$activities = [
    "Shape Your Dreams" => 185,
    "Paint Your Dreams" => 125,
    "Clay & Creativity" => 150
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["id"] ?? 0);

    if ($action === "delete") {

        $stmt = $pdo->prepare(
            "DELETE FROM bookings WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$id, $userId]);

        header("Location: pottery.php?success=deleted#my-bookings");
        exit;
    }

    if ($action === "create" || $action === "update") {

        $activity = $_POST["activity"] ?? "";
        $date = $_POST["booking_date"] ?? "";
        $time = $_POST["booking_time"] ?? "";
        $guests = (int)($_POST["guests"] ?? 0);

        $validDate = DateTime::createFromFormat("!Y-m-d", $date);

        if (
            !isset($activities[$activity]) ||
            !$validDate ||
            $validDate->format("Y-m-d") !== $date ||
            $date < date("Y-m-d") ||
            !preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $time) ||
            strtotime("$date $time") <= time() ||
            $guests < 1 ||
            $guests > 10
        ) {

            $error = "Please enter valid booking details.";

        } else {

            if ($action === "create") {

                $stmt = $pdo->prepare(
                    "INSERT INTO bookings
                    (user_id, activity, booking_date, booking_time, guests)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $userId,
                    $activity,
                    $date,
                    $time,
                    $guests
                ]);

                header("Location: pottery.php?success=created#my-bookings");
                exit;

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE bookings
                    SET activity = ?, booking_date = ?,
                    booking_time = ?, guests = ?, status = 'Pending'
                    WHERE id = ? AND user_id = ?"
                );

                $stmt->execute([
                    $activity,
                    $date,
                    $time,
                    $guests,
                    $id,
                    $userId
                ]);

                header("Location: pottery.php?success=updated#my-bookings");
                exit;
            }
        }
    }
}

$editBooking = null;

if (isset($_GET["edit"])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM bookings WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        (int)$_GET["edit"],
        $userId
    ]);

    $editBooking = $stmt->fetch(PDO::FETCH_ASSOC);
}

$stmt = $pdo->prepare(
    "SELECT * FROM bookings
    WHERE user_id = ?
    ORDER BY booking_date ASC, booking_time ASC"
);

$stmt->execute([$userId]);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$messages = [
    "created" => "Your booking was created successfully!",
    "updated" => "Your booking was updated successfully!",
    "deleted" => "Your booking was cancelled successfully!"
];

$success = $messages[$_GET["success"] ?? ""] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Pottery Studio | Beans &amp; Dreams</title>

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

        <p class="tagline">IMAGINE. CREATE. INSPIRE.</p>

        <h1>Create Your Dreams</h1>

        <p>Turn your imagination into something beautiful.</p>

        <a href="#booking" class="primary-btn">
            Book Your Experience
        </a>

    </section>

    <section class="experiences">

        <h2>Our Pottery Experiences</h2>

        <p>
            Discover your creative side and make memories
            that will last a lifetime.
        </p>

        <div class="experience-grid">

            <article class="experience-card">

                <img src="images/pottery.jpg"
                    alt="Pottery wheel experience">

                <h3>Shape Your Dreams</h3>

                <p>
                    Learn how to shape clay using a pottery wheel
                    and create your own unique masterpiece.
                </p>

                <p><strong>Duration: 2 hours</strong></p>

                <h3 class="package-price">EC$185.00</h3>

                <p>Per person</p>

                <a href="#booking" class="primary-btn"
                    onclick="chooseActivity('Shape Your Dreams')">
                    Book Now
                </a>

            </article>

            <article class="experience-card">

                <img src="images/painting.jpg"
                    alt="Ceramic painting experience">

                <h3>Paint Your Dreams</h3>

                <p>
                    Express your imagination by painting
                    beautiful ceramic pieces with your favourite colours.
                </p>

                <p><strong>Duration: 1 hour</strong></p>

                <h3 class="package-price">EC$125.00</h3>

                <p>Per person</p>

                <a href="#booking" class="primary-btn"
                    onclick="chooseActivity('Paint Your Dreams')">
                    Book Now
                </a>

            </article>

            <article class="experience-card">

                <img src="images/clay.jpg"
                    alt="Hand-building pottery experience">

                <h3>Clay &amp; Creativity</h3>

                <p>
                    Use your hands to create unique clay bowls,
                    decorations and meaningful keepsakes.
                </p>

                <p><strong>Duration: 1.5 hours</strong></p>

                <h3 class="package-price">EC$150.00</h3>

                <p>Per person</p>

                <a href="#booking" class="primary-btn"
                    onclick="chooseActivity('Clay &amp; Creativity')">
                    Book Now
                </a>

            </article>

        </div>

    </section>

    <section class="package-includes">

        <p class="tagline">MORE THAN JUST POTTERY</p>

        <h2>Every Experience Includes</h2>

        <div class="benefits-grid">

            <div class="benefit-card">

                <h3>Complimentary Drink</h3>

                <p>Enjoy a complimentary coffee or tea.</p>

            </div>

            <div class="benefit-card">

                <h3>Materials &amp; Equipment</h3>

                <p>Everything you need to bring your ideas to life.</p>

            </div>

            <div class="benefit-card">

                <h3>Guided Instruction</h3>

                <p>Friendly guidance for beginners and experienced creators.</p>

            </div>

            <div class="benefit-card">

                <h3>Your Own Masterpiece</h3>

                <p>
                    Keep your finished creation, including glazing
                    and firing where applicable.
                </p>

            </div>

        </div>

    </section>

    <section class="booking-section" id="booking">

        <div class="booking-form">

            <h2>
                <?= $editBooking
                    ? "Edit Your Booking"
                    : "Book Your Experience" ?>
            </h2>

            <p>Make time for creativity and relaxation.</p>

            <?php if ($error): ?>

                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <form method="POST" action="<?= $editBooking
                ? 'pottery.php?edit=' . (int)$editBooking['id'] . '#booking'
                : 'pottery.php#booking' ?>">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <input type="hidden" name="action"
                    value="<?= $editBooking ? "update" : "create" ?>">

                <input type="hidden" name="id"
                    value="<?= (int)($editBooking["id"] ?? 0) ?>">

                <label for="activity">
                    Choose an Activity
                </label>

                <select name="activity" id="activity" required>

                    <option value="">Select an activity</option>

                    <?php foreach ($activities as $name => $price): ?>

                        <option
                            value="<?= htmlspecialchars($name) ?>"
                            data-price="<?= $price ?>"
                            <?= ($_POST["activity"] ?? $editBooking["activity"] ?? "") === $name
                                ? "selected" : "" ?>>

                            <?= htmlspecialchars($name) ?>
                            - EC$<?= number_format($price, 2) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="booking_date">Booking Date</label>

                <input type="date"
                    name="booking_date"
                    id="booking_date"
                    min="<?= date("Y-m-d") ?>"
                    value="<?= htmlspecialchars($_POST["booking_date"] ?? $editBooking["booking_date"] ?? "") ?>"
                    required>

                <label for="booking_time">Booking Time</label>

                <input type="time"
                    name="booking_time"
                    id="booking_time"
                    value="<?= htmlspecialchars(substr($_POST["booking_time"] ?? $editBooking["booking_time"] ?? "", 0, 5)) ?>"
                    required>

                <label for="guests">Number of Guests</label>

                <input type="number"
                    name="guests"
                    id="guests"
                    min="1"
                    max="10"
                    value="<?= (int)($_POST["guests"] ?? $editBooking["guests"] ?? 1) ?>"
                    required>

                <div class="booking-total">

                    Estimated Total:

                    <strong id="total">EC$0.00</strong>

                </div>

                <p class="booking-note">
                    All prices are in Eastern Caribbean dollars.
                    Bookings are subject to confirmation.
                </p>

                <button type="submit">

                    <?= $editBooking
                        ? "Update Booking"
                        : "Submit Booking" ?>

                </button>

                <?php if ($editBooking): ?>

                    <p>
                        <a href="pottery.php#booking">
                            Cancel Editing
                        </a>
                    </p>

                <?php endif; ?>

            </form>

        </div>

    </section>

    <section class="my-bookings" id="my-bookings">

        <h2>My Bookings</h2>

        <p>View and manage your pottery experiences.</p>

        <?php if ($success): ?>

            <p class="success">
                <?= htmlspecialchars($success) ?>
            </p>

        <?php endif; ?>

        <?php if (empty($bookings)): ?>

            <p>You have not made any bookings yet.</p>

        <?php else: ?>

            <div class="table-wrapper">

                <table class="booking-table">

                    <thead>

                        <tr>

                            <th>Activity</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Guests</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($bookings as $booking): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($booking["activity"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($booking["booking_date"]) ?>
                                </td>

                                <td>
                                    <?= date("g:i A", strtotime($booking["booking_time"])) ?>
                                </td>

                                <td>
                                    <?= (int)$booking["guests"] ?>
                                </td>

                                <td>
                                    EC$<?= number_format(
                                        ($activities[$booking["activity"]] ?? 0)
                                        * $booking["guests"], 2
                                    ) ?>
                                </td>

                                <td>
                                    <span class="booking-status">
                                        <?= htmlspecialchars($booking["status"]) ?>
                                    </span>
                                </td>

                                <td>

                                    <a class="edit-btn"
                                        href="pottery.php?edit=<?= (int)$booking["id"] ?>#booking">

                                        Edit

                                    </a>

                                    <form method="POST"
                                        action="pottery.php"
                                        onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                                        <input type="hidden"
                                            name="action"
                                            value="delete">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= (int)$booking["id"] ?>">

                                        <button class="delete-btn"
                                            type="submit">

                                            Cancel

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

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

    const activity = document.getElementById("activity");
    const guests = document.getElementById("guests");
    const total = document.getElementById("total");

    function calculateTotal() {

        const selected = activity.options[activity.selectedIndex];

        const price = Number(selected.dataset.price || 0);

        const quantity = Math.max(0, Number(guests.value || 0));

        total.textContent =
            "EC$" + (price * quantity).toFixed(2);

    }

    function chooseActivity(name) {

        activity.value = name;

        calculateTotal();

    }

    activity.addEventListener("change", calculateTotal);

    guests.addEventListener("input", calculateTotal);

    calculateTotal();

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>