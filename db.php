<?php
$server = "localhost";
$username = "root";
$password = "root";
$dbname = "herald_db";

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("connection failed");
}
// echo 'hell world';
?>
