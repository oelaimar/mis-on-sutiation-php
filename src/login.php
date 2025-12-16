<?php 
require_once __DIR__ . "/assets/config.php";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    
    $name = $_post["email"];
    $password = $_post["psw"];

    header("location: /");

}