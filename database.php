<?php
// Connect to the Orbital Command database.
$connection = new mysqli("127.0.0.1", "root", "", "orbital_command");

// Check whether the database connection worked.
if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}
?>
