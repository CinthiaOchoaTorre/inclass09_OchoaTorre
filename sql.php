<?php
// ==========================================
// PART 1: Connection & Server Info
// ==========================================

$host = "localhost";
$user = "cochoatorre1";
$pass = "cochoatorre1";
$dbname = "cochoatorre1";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "Could not connect to server\n";
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection established \n";
}

echo $conn->server_info . "\n";

$conn->close();


// ==========================================
// PART 2: Create employees table
// ==========================================

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "Could not connect to server\n";
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("DROP TABLE IF EXISTS employees");

$sql = "CREATE TABLE employees (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    job VARCHAR(50) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    hire_date DATE NOT NULL,
    department_id INT NOT NULL,
    department_name VARCHAR(50) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table employees created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

$conn->close();


// ==========================================
// PART 3: Insert initial records
// ==========================================

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "Could not connect to server\n";
    die("Connection failed: " . $conn->connect_error);
}

$sql1 = "INSERT INTO employees (name, job, salary, hire_date, department_id, department_name)
         VALUES ('Alice Johnson', 'Developer', 68000.00, '2023-04-15', 10, 'Engineering')";
$sql2 = "INSERT INTO employees (name, job, salary, hire_date, department_id, department_name)
         VALUES ('Marcus Lee', 'Analyst', 55000.00, '2022-09-01', 20, 'Finance')";

if ($conn->query($sql1) === TRUE && $conn->query($sql2) === TRUE) {
    echo "Records inserted successfully\n";
} else {
    echo "Error inserting records: " . $conn->error . "\n";
}

$conn->close();


// ==========================================
// PART 4: Update a record
// ==========================================

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "Could not connect to server\n";
    die("Connection failed: " . $conn->connect_error);
}

$sql = "UPDATE employees SET salary = 71000.00 WHERE name = 'Alice Johnson'";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully\n";
} else {
    echo "Error updating record: " . $conn->error . "\n";
}

$conn->close();


// ==========================================
// PART 5: Insert array data & display sorted
// ==========================================

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "Could not connect to server\n";
    die("Connection failed: " . $conn->connect_error);
}

$data = [
    ["Priya Patel", "HR Specialist", 60000.00, "2021-11-20", 30, "Human Resources"],
    ["John Doe", "Manager", 82000.00, "2020-06-10", 10, "Engineering"],
    ["Jane Smith", "Accountant", 58000.00, "2022-01-05", 20, "Finance"]
];

foreach ($data as $emp) {
    $sql = "INSERT INTO employees (name, job, salary, hire_date, department_id, department_name)
            VALUES ('{$emp[0]}', '{$emp[1]}', {$emp[2]}, '{$emp[3]}', {$emp[4]}, '{$emp[5]}')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully\n";
    } else {
        echo "Error: " . $sql . "\n" . $conn->error . "\n";
    }
}

// Fetch and display sorted data
$sql = "SELECT * FROM employees ORDER BY salary DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Sorted data by salary:\n";
    while ($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"] . " - Name: " . $row["name"] .
             " - Job: " . $row["job"] .
             " - Salary: " . $row["salary"] .
             " - Dept: " . $row["department_name"] . "\n";
    }
} else {
    echo "0 results\n";
}

$conn->close();
?>
