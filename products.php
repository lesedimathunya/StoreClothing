<?php
/**
 * Products Display Page
 * Displays tblClothes data in a table with images
 * Each row has Add to Cart button showing product image in popup
 */

include 'db.php';
session_start();

// Get all products
$stmt = $conn->prepare("SELECT * FROM tblClothes ORDER BY category, product_name");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClothingStore - Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h2 {
            font-size: 24px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        
        .products-table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .products-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .products-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .products-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .products-table tr:hover {
            background: #f9f9f9;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-add-cart:hover {
            transform: scale(1.05);
        }
        
        /* Modal Popup Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            position: relative;
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            border-radius: 20px;
            text-align: center;
            animation: slideIn 0.3s;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .modal-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 10px;
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            color: #999;
        }
        
        .close:hover {
            color: #333;
        }
        
        .modal-product-name {
            font-size: 24px;
            margin: 15px 0 10px;
            color: #333;
        }
        
        .modal-product-price {
            font-size: 20px;
            color: #667eea;
            font-weight: 600;
        }
        
        .modal-close-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 8px;
            margin-top: 15px;
            cursor: pointer;
        }
        
        .price {
            color: #667eea;
            font-weight: 700;
            font-size: 18px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-instock {
            background: #e8f5e9;
            color: #4caf50;
        }
        
        .badge-lowstock {
            background: #fff3e0;
            color: #ff9800;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>👕 ClothingStore</h2>
        <div class="nav-links">
            <a href="products.php">Products</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="user_dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="container">
        <div class="page-title">
            <h1>Our Collection</h1>
            <p>Discover the latest fashion at great prices</p>
        </div>
        
        <div class="products-table">
             <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $product): ?>
                    <tr>
                        <td>
                            <img src="images/<?php echo htmlspecialchars($product['image_filename']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                 class="product-image"
                                 onerror="this.src='images/placeholder.jpg'">
                        </td>
                        <td><strong><?php echo htmlspecialchars($product['product_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td><?php echo htmlspecialchars($product['size']); ?></td>
                        <td class="price">$<?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <?php if($product['stock_quantity'] > 10): ?>
                                <span class="badge badge-instock">In Stock</span>
                            <?php else: ?>
                                <span class="badge badge-lowstock">Low Stock</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn-add-cart" 
                                    onclick="showProductPopup(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                🛒 Add to Cart
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal Popup for Product Image -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <img id="modalImage" class="modal-image" src="" alt="">
            <h3 id="modalProduct class="modal-product-name"></h3>
            <p id="modalProductPrice" class="modal-product-price"></p>
            <p id="modalProductSize"></p>
            <button class="modal-close-btn" onclick="closeModal()">Close</button>
        </div>
    </div>
    
    <script>
        function showProductPopup(product) {
            // Set modal content
            document.getElementById('modalImage').src = 'images/' + product.image_filename;
            document.getElementById('modalProductName').innerHTML = product.product_name;
            document.getElementById('modalProductPrice').innerHTML = '$' + parseFloat(product.price).toFixed(2);
            document.getElementById('modalProductSize').innerHTML = 'Size: ' + product.size;
            
            // Show modal
            document.getElementById('productModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('productModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>