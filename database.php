
<?php

// Database information
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pawfectday";

// Connect to the MySQL database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection failed
if (!$conn) {
    die("Connection failed.");
}

?>
