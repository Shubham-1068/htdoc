<?php
<?php
$server   = "localhost";
$user     = "root";
$pass     = "";
$database = "hit4";

/* connect */
$conn = mysqli_connect($server, $user, $pass, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* create 'oops' table */
$sql = "CREATE TABLE IF NOT EXISTS `oops` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `username` VARCHAR(100) NULL,
    `email` VARCHAR(150) NULL,
    `subject` VARCHAR(255) NULL,
    `message` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo \"Table 'oops' created or already exists.\";
} else {
    echo \"Error creating table: \" . mysqli_error($conn);
}

mysqli_close($conn);
?>