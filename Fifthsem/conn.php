<?php 

$server = "localhost";
$user = "root";
$pass = "";
$database = "hit5";

$conn = mysqli_connect($server, $user, $pass, $database);

if (!$conn) {
    die("<script>alert('Connection Failed.')</script>");
    
}

?>