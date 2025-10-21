<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_portal"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
