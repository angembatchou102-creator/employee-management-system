<?php
require_once "config/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        header("Location: index.php");
        exit;
    }
    $error = "Incorrect email or password.";
}
$page_title = "Login";
require "includes/header.php";
?>
<section class="auth-card">
    <h1>Welcome back</h1>
    <p class="muted">Login to continue to employee records.</p>
    <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST" action="login.php">
        <label>Email address</label><input type="email" name="email" required>
        <label>Password</label><input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p class="muted">No account? <a href="register.php" style="color: #2563eb; text-decoration: none; font-weight: bold; font-size: 16px;">Register here</a>.</p>
</section>
<?php require "includes/footer.php"; ?>
