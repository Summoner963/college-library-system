<?php

$dbservername = getenv('MYSQL_HOST') ?: 'localhost';
$dbusername   = getenv('MYSQL_USER') ?: 'root';
$dbpassword   = getenv('MYSQL_PASSWORD') ?: '';
$dbname       = getenv('MYSQL_DATABASE') ?: 'lms';
$dbport       = getenv('MYSQL_PORT') ?: 3306;

$conn = mysqli_connect($dbservername, $dbusername, $dbpassword, $dbname, $dbport);

if (!$conn) {
    echo "Connected unsuccessfully";
    die("Connection failed: " . mysqli_connect_error());
}
?>