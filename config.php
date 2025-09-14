<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Your MySQL username
define('DB_PASSWORD', '@Mayurshi123');     // Your MySQL password
define('DB_NAME', 'library_db');

// Attempt to connect to MySQL database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);


// Check connection
if($conn === false){
    die("ERROR: Could not connect. " . $conn->connect_error);
}

// Set timezone (optional, but good practice)
date_default_timezone_set('America/New_York'); // Adjust to your timezone
?>