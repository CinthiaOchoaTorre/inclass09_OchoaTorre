<?php
require "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name          = trim($_POST["name"]);
    $job           = trim($_POST["job"]);
    $salary        = floatval($_POST["salary"]);
    $hire_date     = $_POST["hire_date"];
    $department_id = intval($_POST["department_id"]);
    $department    = trim($_POST["department_name"]);

    if ($name === "" || $job === "") {
        $message = "Name and job are required.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO employees (name, job, salary, hire_date, department_id, department_name)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdsis", $name, $job, $salary, $hire_date, $department_id, $department);

        if ($stmt->execute()) {
            $message = "Employee saved successfully.";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Demo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-wrap">
        <div class="demo-card">
            <h1>Add an Employee</h1>
            <p>This form demonstrates the full HTML form &rarr; PHP &rarr; MySQL flow with a prepared statement.</p>

            <?php if ($message): ?>
                <p class="msg"><strong><?php echo htmlspecialchars($message); ?></strong></p>
            <?php endif; ?>

            <form method="post" action="employee_demo.php">
                <label>Name
                    <input type="text" name="name" required>
                </label>

                <label>Job
                    <input type="text" name="job" required>
                </label>

                <label>Salary
                    <input type="number" step="0.01" name="salary" required>
                </label>

                <label>Hire Date
                    <input type="date" name="hire_date" required>
                </label>

                <label>Department ID
                    <input type="number" name="department_id" required>
                </label>

                <label>Department Name
                    <input type="text" name="department_name" required>
                </label>

                <button type="submit">Save Employee</button>
            </form>

            <p><a href="read_employees.php">View employee records</a></p>
        </div>
    </div>
</body>
</html>
