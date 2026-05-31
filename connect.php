<?php

// connect.php

$server = 'localhost';
$username = 'root';
$password = '';
$database = 'nuclearkitten';

$conn = mysqli_connect($server, $username, $password, $database);

// CHECK CONNECTION
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// SET CHARSET (BELANGRIJK)
mysqli_set_charset($conn, "utf8mb4");

?>