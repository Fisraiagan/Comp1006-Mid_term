<?php
include "includes/header.php";
?>

    <h1>Event Registration</h1>

    <form action="process_add.php" method="POST">

        <label for="first_name">First Name:</label><br>
        <input type="text" id="first_name" name="first_name"><br><br>

        <label for="last_name">Last Name:</label><br>
        <input type="text" id="last_name" name="last_name"><br><br>

        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email"><br><br>

        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone"><br><br>

        <button type="submit">Register</button>

    </form>

    <p>
        <a href="admin_update.php">Go to Admin Page</a>
    </p>
<?php 
include "includes/footer.php";
?>