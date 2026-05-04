<?php
// loadClothingStore.php - Script to create and populate database
$servername = "localhost";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop database if exists
    $conn->exec("DROP DATABASE IF EXISTS ClothingStore");
    echo "Database dropped successfully<br>";
    
    // Create database
    $conn->exec("CREATE DATABASE ClothingStore");
    echo "Database created successfully<br>";
    
    // Use the database
    $conn->exec("USE ClothingStore");
    
    // Read and execute SQL from file
    $sql = file_get_contents("database_structure.sql");
    $conn->exec($sql);
    echo "Tables created successfully<br>";
    
    // Insert sample admin
    $conn->exec("INSERT INTO tblAdmin (username, email, password_hash, full_name) VALUES ('admin', 'admin@clothingstore.com', MD5('admin123'), 'System Administrator')");
    echo "Sample admin created<br>";
    
    // Insert sample clothes
    $clothes = [
        "INSERT INTO tblClothes (product_name, category, size, price, stock_quantity, image_filename) VALUES ('T-Shirt', 'Casual', 'M', 199.99, 50, 'tshirt.jpg')",
        "INSERT INTO tblClothes (product_name, category, size, price, stock_quantity, image_filename) VALUES ('Jeans', 'Denim', '32', 499.99, 30, 'jeans.jpg')",
        "INSERT INTO tblClothes (product_name, category, size, price, stock_quantity, image_filename) VALUES ('Jacket', 'Winter', 'L', 899.99, 20, 'jacket.jpg')",
        "INSERT INTO tblClothes (product_name, category, size, price, stock_quantity, image_filename) VALUES ('Dress', 'Formal', 'S', 699.99, 25, 'dress.jpg')",
        "INSERT INTO tblClothes (product_name, category, size, price, stock_quantity, image_filename) VALUES ('Shorts', 'Summer', 'M', 299.99, 40, 'shorts.jpg')"
    ];
    
    foreach($clothes as $item) {
        $conn->exec($item);
    }
    echo "Sample clothes data inserted<br>";
    
    echo "<h3>Database setup completed successfully!</h3>";
    echo "<a href='login.php'>Go to Login Page</a>";
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>