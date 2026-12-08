<?php
require_once "includes/auth.php";
require_login();
require_once "config/db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $job_title = trim($_POST["job_title"] ?? "");
    $salary_input = trim($_POST["salary"] ?? "");
    $date_hired = trim($_POST["date_hired"] ?? "");

    $salary = $salary_input === "" ? null : filter_var($salary_input, FILTER_VALIDATE_FLOAT);
    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $department === "" || $job_title === "") {
        $error = "Name, valid email, department and job title are required.";
    } elseif ($salary_input !== "" && ($salary === false || $salary < 0)) {
        $error = "Enter a valid non-negative salary.";
    } else {
        $date_hired = $date_hired === "" ? null : $date_hired;
        $stmt = $conn->prepare("INSERT INTO employees (full_name, email, phone, department, job_title, salary, date_hired) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssds", $full_name, $email, $phone, $department, $job_title, $salary, $date_hired);
        if ($stmt->execute()) {
            header("Location: index.php?message=" . urlencode("Employee added successfully."));
            exit;
        }
        $error = "Could not add employee. Please check the details and try again.";
        $stmt->close();
    }
}
$page_title = "Add Employee";
require "includes/header.php";
?>
<section class="form-card">
    <h1>Add an employee</h1>
    <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST" action="create.php">
        <label>Full name</label><input name="full_name" required value="<?= htmlspecialchars($_POST["full_name"] ?? "") ?>">
        <label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">

        <label>Phone</label><input name="phone" value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>">

        <label>Department</label><input name="department" required value="<?= htmlspecialchars($_POST["department"] ?? "") ?>">

        <label>Job title</label><input name="job_title" required value="<?= htmlspecialchars($_POST["job_title"] ?? "") ?>">

        <label>Salary</label><input type="number" name="salary" min="0" step="0.01" value="<?= htmlspecialchars($_POST["salary"] ?? "") ?>">

        <label>Date hired</label><input type="date" name="date_hired" value="<?= htmlspecialchars($_POST["date_hired"] ?? "") ?>">
        
        <div class="form-actions"><button type="submit">Save Employee</button><a class="button-link secondary" href="index.php">Cancel</a></div>
    </form>
</section>
<?php require "includes/footer.php"; ?>
