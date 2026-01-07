<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "student_portal";

// $host = "localhost";
// $user = "np03cs4a240202";
// $password = "YMKNDJBJ0H";
// $dbname = "np03cs4a240202";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
