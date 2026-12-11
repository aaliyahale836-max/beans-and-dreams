<?php
session_start();
require_once "includes/db.php";

$error = "";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Process the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        $error = "Invalid request. Please try again.";
    } elseif (empty($name) || empty($email) || empty($password)) {
        $error = "Please complete all fields.";
    } elseif (strlen($name) > 100 || strlen($email) > 150) {
        $error = "Name or email is too long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = "Password must contain 8 to 72 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Securely hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hashedPassword]);

            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {
            $error = $e->getCode() === "23000"
                ? "This email is already registered."
                : "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Beans &amp; Dreams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">

    <main class="auth-card">

        <h1>Beans &amp; Dreams</h1>
        <p class="slogan">Sip. Create. Dream.</p>

        <h2>Create an Account</h2>
        <p>Begin your creative journey with us.</p>

        <?php if ($error): ?>
            <p class="error" role="alert">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                placeholder="Enter your full name"
                maxlength="100" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                placeholder="Enter your email"
                maxlength="150" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Create a password"
                minlength="8" maxlength="72" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password"
                name="confirm_password"
                placeholder="Confirm your password" required>

            <button type="submit">Create Account</button>

        </form>

        <p>Already have an account?
            <a href="login.php">Log in</a>
        </p>

    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(element) {
    new bootstrap.Tooltip(element);
});
</script>
</body>
</html>