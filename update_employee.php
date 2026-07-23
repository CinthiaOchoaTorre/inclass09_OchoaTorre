<?php
require "db_connect.php";

$message = "";
$id = isset($_GET["id"]) ? intval($_GET["id"]) : (isset($_POST["id"]) ? intval($_POST["id"]) : 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name          = trim($_POST["name"]);
    $job           = trim($_POST["job"]);
    $salary        = floatval($_POST["salary"]);
    $hire_date     = $_POST["hire_date"];
    $department_id = intval($_POST["department_id"]);
    $department    = trim($_POST["department_name"]);

    $stmt = $conn->prepare(
        "UPDATE employees
         SET name = ?, job = ?, salary = ?, hire_date = ?, department_id = ?, department_name = ?
         WHERE id = ?"
    );
    $stmt->bind_param("ssdsisi", $name, $job, $salary, $hire_date, $department_id, $department, $id);

    if ($stmt->execute()) {
        $message = "Employee updated. Rows affected: " . $stmt->affected_rows;
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$employee = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $employee = $res->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-wrap">
        <div class="demo-card">
            <h1>Update Employee</h1>

            <?php if ($message): ?>
                <p class="msg"><strong><?php echo htmlspecialchars($message); ?></strong></p>
            <?php endif; ?>

            <?php if ($employee): ?>
                <form method="post" action="update_employee.php">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($employee['id']); ?>">
                    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required></label>
                    <label>Job <input type="text" name="job" value="<?php echo htmlspecialchars($employee['job']); ?>" required></label>
                    <label>Salary <input type="number" step="0.01" name="salary" value="<?php echo htmlspecialchars($employee['salary']); ?>" required></label>
                    <label>Hire Date <input type="date" name="hire_date" value="<?php echo htmlspecialchars($employee['hire_date']); ?>" required></label>
                    <label>Department ID <input type="number" name="department_id" value="<?php echo htmlspecialchars($employee['department_id']); ?>" required></label>
                    <label>Department Name <input type="text" name="department_name" value="<?php echo htmlspecialchars($employee['department_name']); ?>" required></label>
                    <button type="submit">Save Changes</button>
                </form>
            <?php else: ?>
                <p>No employee found. Try selecting one from <a href="read_employees.php">the list</a>.</p>
            <?php endif; ?>

            <p><a href="read_employees.php">Back to all employees</a></p>
        </div>
    </div>
</body>
</html>
