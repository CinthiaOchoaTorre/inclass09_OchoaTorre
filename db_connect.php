<?php

$host   = "localhost";
$user   = "cochoatorre1";   
$pass   = "cochoatorre1";   
$dbname = "cochoatorre1";   

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
