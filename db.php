<?php
$servername = "localhost";
$username = "root";
$password = ""; // default for xampp
$dbname = "project"; // change this to your DB name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>