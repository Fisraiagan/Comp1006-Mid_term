<?php
require "db.php";
// Validate and sanitize input
$id = $_POST['id'] ?? null;

if(!$id ) {
    echo "Invalid ID.";
    exit;
}

// Fetch the existing member data
$sql = "SELECT * FROM registrations WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
// Fetch the member data as an associative array
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$member) {
    echo "Member not found.";
    exit;
}
include "includes/header.php";
?>
<h1 class="heading">Edit Registration</h1>
<!-- Edit Registration Form -->
<form action="process_update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
    <div class="mb-3">
        <label for="first_name" class="form-label">First Name</label>
        <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo ($member['first_name']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="last_name" class="form-label">Last Name</label>
        <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo ($member['last_name']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo ($member['phone']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo ($member['email']); ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Registration</button>