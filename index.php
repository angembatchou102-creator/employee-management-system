<?php
require_once "includes/auth.php";
require_login();
require_once "config/db.php";

$page_title = "Employee Records";
$result = $conn->query("SELECT id, full_name, email, phone, department, job_title, salary, date_hired FROM employees ORDER BY id DESC");
require "includes/header.php";
?>
<div class="page-heading">
    <div>
        <h1>Employee Records</h1>
        <p class="muted">Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>.</p>
    </div>
    <a class="button-link" href="create.php">+ Add Employee</a>
</div>
<?php if (isset($_GET["message"])): ?>
    <p class="alert success"><?= htmlspecialchars($_GET["message"]) ?></p>
<?php endif; ?>
<div class="table-wrap">
<table>
    <thead>
        <tr><th>ID</th><th>Full name</th><th>Email</th><th>Phone</th><th>Department</th><th>Job title</th><th>Salary</th><th>Date hired</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($employee = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$employee["id"] ?></td>
            <td><?= htmlspecialchars($employee["full_name"]) ?></td>
            <td><?= htmlspecialchars($employee["email"]) ?></td>
            <td><?= htmlspecialchars($employee["phone"] ?? "") ?></td>
            <td><?= htmlspecialchars($employee["department"]) ?></td>
            <td><?= htmlspecialchars($employee["job_title"]) ?></td>
            <td><?= $employee["salary"] !== null ? number_format((float)$employee["salary"], 2) : "—" ?></td>
            <td><?= htmlspecialchars($employee["date_hired"] ?? "—") ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= (int)$employee["id"] ?>">Edit</a>
                <form class="inline-form" method="POST" action="delete.php" onsubmit="return confirm('Delete this employee record?');">
                    <input type="hidden" name="id" value="<?= (int)$employee["id"] ?>">
                    <button class="link-button danger-text" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="9" class="empty">No employees yet. Select “Add Employee” to create the first record.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require "includes/footer.php"; ?>
