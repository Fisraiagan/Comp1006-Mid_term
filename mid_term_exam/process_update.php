<?php
require "db.php";

$id = $_POST['id'] ?? null;
if(!$id || !is_numeric($id)) {
    echo "Invalid ID.";
    exit;
}   
// Validate and sanitize input
$firstName = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS);
$lastName = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

$errors = [];
// Validate required fields
if ($firstName === null || $firstName === '') {
    $errors[] = "First Name is Required."; 
}   
if ($lastName === null || $lastName === '') {
    $errors[] = "Last Name is Required."; 
}   
   
if ($phone === null || $phone === '') {
    $errors[] = "Phone is Required."; 
}   
if ($email === null || $email === '') {
    $errors[] = "Email is Required."; 
}
else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email must be a valid email."; 
}   
// If there are errors, display them and stop processing the form
if(!empty($errors)) {
    echo "<h2>Errors Found:</h2>";
    foreach($errors as $error) {
        echo "<p>$error</p>";
    }
    exit(); //stop processing form
}   

// Update the registration in the database
$sql = "UPDATE registrations SET first_name = ?, last_name = ?, phone = ?, email = ? WHERE id = ?";
// Prepare and execute the SQL statement
$stmt = $pdo->prepare($sql);
$stmt->execute([$firstName, $lastName, $phone, $email, $id]);
header("Location: index.php");  