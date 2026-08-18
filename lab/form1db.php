<?php

$host = "localhost";
$user = "root";
$password = "";
$databse="portfolio_db";
$conn = mysqli_connect($host, $user, $password,$databse);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


$conn = mysqli_connect($host, $user, $password, $databse  );

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>




