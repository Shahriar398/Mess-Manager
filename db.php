<?php

$conn = mysqli_connect("localhost", "root", "", "mess manager");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>