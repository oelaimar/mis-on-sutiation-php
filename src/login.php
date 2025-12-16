<?php
require_once __DIR__ . "/assets/config.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["psw"];

    $sql = "INSERT INTO useres (email, password) VALUES ($email, $password)";
    $result = mysqli_query($conn, $sql);

    header("location: /");
}
