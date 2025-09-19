<?php
// db.php - Database connection file

$servername = "bxzwannhvg7ajgyfdbdx-mysql.services.clever-cloud.com";   // MySQL host name
$username   = "uztevfxnfdxspwug";              // MySQL username
$password   = "TzYMLIrz5hq2CarE4cvg";              // Your InfinityFree password
$dbname     = "bxzwannhvg7ajgyfdbdx";
$port =         // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname,$port);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed:" . $conn->connect_error);
} else {
    // Optional for testing
    // echo "✅ Connected successfully!";
}
?>
