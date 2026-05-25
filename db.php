<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "delldealer";
$port = 3307;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname,
    $port
);

if (!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

?>