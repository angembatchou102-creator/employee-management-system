<?php
require_once "config/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = "Enter your name, a valid email and a password of at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "The passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $error = "That email address is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $full_name, $email, $hash);
            if ($stmt->execute()) $success = "Registration successful. You can now log in.";
            else $error = "Registration failed. Please try again.";
            $stmt->close();
        }
    }
}
$page_title = "Register";
require "includes/header.php";
?>
<section class="auth-card">
    <h1>Create an account</h1>
    <p class="muted">Register to manage employee records.</p>
    <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($success): ?><p class="alert success"><?= htmlspecialchars($success) ?></p><?php endif; ?>
    <form method="POST" action="register.php">
        <label>Full name</label>
        <input name="full_name" required value="<?= htmlspecialchars($_POST["full_name"] ?? "") ?>">
        <label>Email address</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
        <label>Password (at least 8 characters)</label>
        <input type="password" name="password" minlength="8" required>
        <label>Confirm password</label>
        <input type="password" name="confirm_password" minlength="8" required>
        <button type="submit">Register</button>
    </form>
    <p class="muted">Already registered? <a href="login.php" style="color: #2563eb; text-decoration: none; font-weight: bold; font-size: 16px;">Login here</a>.</p>
</section>
<?php require "includes/footer.php"; ?>
