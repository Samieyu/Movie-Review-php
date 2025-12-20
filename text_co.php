<?php
$server = "localhost";
$username = "root";
$pass = "";
$database = "movieReview";

$conn = new mysqli($server, $username, $pass, $database);

if ($conn->connect_error) {
  die("database is not connect" . $conn->connect_error);
}
echo "Database is successfull!";

?>