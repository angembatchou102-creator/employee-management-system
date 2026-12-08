<?php
require_once "includes/auth.php";
require_login();
require_once "config/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT id, full_name, email, phone, department, job_title, salary, date_hired FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$employee) {
    header("Location: index.php?message=" . urlencode("Employee not found."));
    exit;
}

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
        $update = $conn->prepare("UPDATE employees SET full_name=?, email=?, phone=?, department=?, job_title=?, salary=?, date_hired=? WHERE id=?");
        $update->bind_param("sssssdsi", $full_name, $email, $phone, $department, $job_title, $salary, $date_hired, $id);
        if ($update->execute()) {
            header("Location: index.php?message=" . urlencode("Employee updated successfully."));
            exit;
        }
        $error = "Could not update employee. Please try again.";
        $update->close();
    }
    $employee = ["id"=>$id, "full_name"=>$full_name, "email"=>$email, "phone"=>$phone,
        "department"=>$department, "job_title"=>$job_title, "salary"=>$salary_input,
        "date_hired"=>$date_hired];
}
$page_title = "Edit Employee";
require "includes/header.php";
?>
<section class="form-card">
    <h1>Edit employee</h1>
    <?php if ($error): ?><p class="alert error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST" action="edit.php?id=<?= (int)$id ?>">
        <label>Full name</label><input name="full_name" required value="<?= htmlspecialchars($employee["full_name"]) ?>">
        <label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($employee["email"]) ?>">
        <label>Phone</label><input name="phone" value="<?= htmlspecialchars($employee["phone"] ?? "") ?>">
        <label>Department</label><input name="department" required value="<?= htmlspecialchars($employee["department"]) ?>">
        <label>Job title</label><input name="job_title" required value="<?= htmlspecialchars($employee["job_title"]) ?>">
        <label>Salary</label><input type="number" name="salary" min="0" step="0.01" value="<?= htmlspecialchars((string)($employee["salary"] ?? "")) ?>">
        <label>Date hired</label><input type="date" name="date_hired" value="<?= htmlspecialchars($employee["date_hired"] ?? "") ?>">
        <div class="form-actions"><button type="submit">Update Employee</button><a class="button-link secondary" href="index.php">Cancel</a></div>
    </form>
</section>
<?php require "includes/footer.php"; ?>
