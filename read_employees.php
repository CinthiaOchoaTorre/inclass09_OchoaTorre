<?php
require "db_connect.php";

$sql = "SELECT id, name, job, salary, hire_date, department_id, department_name
        FROM employees ORDER BY name ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Employees</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-wrap">
        <div class="demo-card">
            <h1>Employee Records</h1>
            <p><a href="create_employee.php">Add new employee</a></p>

            <table>
                <tr>
                    <th>ID</th><th>Name</th><th>Job</th><th>Salary</th>
                    <th>Hire Date</th><th>Dept ID</th><th>Department</th><th>Actions</th>
                </tr>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["job"]); ?></td>
                            <td><?php echo htmlspecialchars($row["salary"]); ?></td>
                            <td><?php echo htmlspecialchars($row["hire_date"]); ?></td>
                            <td><?php echo htmlspecialchars($row["department_id"]); ?></td>
                            <td><?php echo htmlspecialchars($row["department_name"]); ?></td>
                            <td>
                                <a href="update_employee.php?id=<?php echo urlencode($row['id']); ?>">Edit</a> |
                                <a href="delete_employee.php?id=<?php echo urlencode($row['id']); ?>"
                                   onclick="return confirm('Delete this employee?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">No records found.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
    <?php $conn->close(); ?>
</body>
</html>
