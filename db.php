<?php
//  Database connection file
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ClothingStore";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // Uncomment for testing
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>