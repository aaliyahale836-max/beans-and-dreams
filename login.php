<?php
session_start();
require_once "includes/db.php";

$error = "";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        $error = "Invalid request. Please try again.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

            header("Location: index.php");
            exit;

        } else {
            $error = "Incorrect email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Beans &amp; Dreams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">

    <main class="auth-card">

        <h1>Beans &amp; Dreams</h1>
        <p class="slogan">Sip. Create. Dream.</p>

        <h2>Welcome Back</h2>
        <p>Your creative escape awaits.</p>

        <?php if (isset($_GET["registered"])): ?>
            <p class="success" role="status">
                Account created successfully! Please log in.
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error" role="alert">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Enter your password" required>

            <button type="submit">Log In</button>

        </form>

        <p>New here?
            <a href="register.php">Create an account</a>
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