<?php
require "db_connect.php";

$message = "";
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Employee deleted. Rows affected: " . $stmt->affected_rows;
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    $message = "No valid ID provided.";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="demo-page">
    <div class="demo-wrap">
        <div class="demo-card">
            <h1>Delete Employee</h1>
            <p class="msg"><strong><?php echo htmlspecialchars($message); ?></strong></p>
            <p><a href="read_employees.php">Back to all employees</a></p>
        </div>
    </div>
</body>
</html>
