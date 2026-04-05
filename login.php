<?php
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo "<script>alert('Login Successful! Welcome $username'); window.location='index.html';</script>";
} else {
    echo "<script>alert('Invalid Username or Password'); window.location='index.html';</script>";
}
?>