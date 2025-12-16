<?php
$host = "mysql";
$user = "user";
$password = "password";
$database = "userDB";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
