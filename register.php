<?php
include 'db.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";

if(mysqli_query($conn, $sql)){
    echo "<script>alert('Signup Successful! Please Login'); window.location='index.html';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>