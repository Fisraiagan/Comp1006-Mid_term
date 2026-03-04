<?php
require "db.php";
include "includes/header.php";
// Fetch all registrations from the database
$sql = "SELECT * FROM registrations ORDER BY id DESC";
$stmt = $pdo->query($sql);
$stmt->execute();
// Fetch all registrations as an associative array
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="container mt-4">
<h2>Event Registrations</h2>
<a href="add.php" >Add New Registration</a>
<!--check if there are any registrations -->
<?php if (count($registrations) === 0): ?>
    <p>No registrations found.</p>   
<?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Display each registration -->
            <?php foreach ($registrations as $registration): ?>
                <tr>
                <td><?= htmlspecialchars($registration['first_name']) ?></td>
                    <td><?= htmlspecialchars($registration['last_name']) ?></td>
                    <td><?= htmlspecialchars($registration['phone']) ?></td>
                    <td><?= htmlspecialchars($registration['email']) ?></td>
                    <td>
                        <!-- Action buttons -->
                        <a href="Admin_update.php?id=<?= $registration['id'] ?>" class="btn btn-warning">Admin_Page</a>
                        <a href="delete.php?id=<?= $registration['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this registration?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif;?>
<?php include "includes/footer.php"; ?>
</main>