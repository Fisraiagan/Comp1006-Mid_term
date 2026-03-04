<?php
require "db.php";
// Validate and sanitize input
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id == false || $id <= 0) {
    echo "Invalid Member ID.";
    exit();
}   
// Delete the member from the database
$sql = "DELETE FROM registrations WHERE id = ?";
// Prepare and execute the SQL statement
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
header("Location: index.php");
?>