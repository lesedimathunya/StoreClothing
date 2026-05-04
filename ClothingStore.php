<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS ClothingStore");

// Select database
$conn->select_db("ClothingStore");

/* =========================
   CREATE USER TABLE
   ========================= */
$conn->query("
CREATE TABLE IF NOT EXISTS tblUser (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100),
    password_hash VARCHAR(255),
    full_name VARCHAR(100),
    status VARCHAR(20),
    user_type VARCHAR(20)
)
");

/* =========================
   INSERT SAMPLE USERS
   ========================= */
$conn->query("
INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type)
VALUES
('katlego', 'katlego@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 'Katlego Molokwane', 'pending', 'customer'),
('john', 'john@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 'John Doe', 'verified', 'customer'),
('mary', 'mary@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 'Mary Smith', 'pending', 'customer')
");

/* =========================
   DONE
   ========================= */
echo "Database and users created successfully!";
?>