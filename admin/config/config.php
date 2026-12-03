<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "wb_mysql";

$mysqli = new mysqli($servername, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
?>
