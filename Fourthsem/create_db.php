<?php
$server   = "localhost";
$user     = "root";
$pass     = "";
$database = "hit4";

$conn = mysqli_connect($server, $user, $pass);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (mysqli_query($conn, $sql)) {
    echo "Database '{$database}' created or already exists.";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}

mysqli_close($conn);
?>