<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); ?>
<?php
include 'db.php';
session_start();

// Function to drop and recreate tblUser
function recreateUserTable($conn) {
    try {
        // Drop table if exists
        $conn->exec("DROP TABLE IF EXISTS tblUser");
        
        // Create tblUser
        $sql = "CREATE TABLE tblUser (
            user_id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
            user_type ENUM('customer', 'admin') DEFAULT 'customer',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->exec($sql);
        echo "Table Users created successfully<br>";
        
        // Load data from UserData.txt
        $file = fopen("UserData.txt", "r");
        while(($line = fgets($file)) !== false) {
            $data = explode(" | ", trim($line));
            if(count($data) == 6) {
                $stmt = $conn->prepare("INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$data[0], $data[1], $data[2], $data[3], $data[4], $data[5]]);
            }
        }
        fclose($file);
        echo "Data loaded successfully from UserData.txt<br>";
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Execute the function
recreateUserTable($conn);
?>