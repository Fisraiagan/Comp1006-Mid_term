<?php
require "db.php";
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
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email must be a valid email."; 
}
// If there are errors, display them and stop processing the form
if(!empty($errors)) {
    foreach ($errors as $error) : ?>
        <li><?php echo $error; ?> </li>
    <?php endforeach;
    //stop the script from executing  
    exit; 
}

// Insert the new registration into the database
$sql = "INSERT INTO registrations (first_name, last_name, phone, email) 
VALUES (?, ?, ?, ?)";
// Prepare and execute the SQL statement
$stmt = $pdo->prepare($sql);
$stmt->execute([$firstName, $lastName, $phone, $email]);
header("Location: index.php");