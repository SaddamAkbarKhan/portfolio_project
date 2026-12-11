<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "portfolio_project";

try {
    //code...
    $con = new PDO("mysql:host=$host;dbname=$db", $user, $password );
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    //throw $th; 
    echo "Connection Failed: ".$e->getMessage();
}
?>