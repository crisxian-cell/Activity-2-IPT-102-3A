<?php
// Get the database connection
require "db.php";

// Get all students from the students table
$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return the students as JSON
header("Content-Type: application/json");
echo json_encode($students, JSON_PRETTY_PRINT);
?>
