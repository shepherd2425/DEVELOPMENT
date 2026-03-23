<?php
require_once "config.php";

$query = "SELECT first_name, last_name, program, gender, registration_number FROM student";
$stmt = $conn->prepare($query);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($students); // corrected variable name
?>