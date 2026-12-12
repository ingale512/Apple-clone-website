<?php

$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "apple_clone"
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>