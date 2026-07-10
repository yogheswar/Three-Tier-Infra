<?php
$host = "localhost";

// MySQL Username
$username = "root";

// MySQL Password
$password = "";

// Database Name
$database = "three_tier_db";



$conn = new mysqli($host, $username, $password, $database);




if ($conn->connect_error) {

    die("Database Connection Failed : " . $conn->connect_error);

}

// Optional
// echo "Database Connected Successfully";

?>