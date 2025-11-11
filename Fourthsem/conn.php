<?php
// Database credentials — update $dbName
$server   = "localhost";
$user     = "root";
$pass     = "";
$database = "hit4";

$conn = mysqli_connect($server, $user, $pass, $database);

if (!$conn) {
    die("<script>alert('Connection Failed.')</script>");
}

mysqli_set_charset($conn, 'utf8mb4');
?>