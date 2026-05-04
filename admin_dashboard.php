<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); ?>
<?php
include 'db.php';
session_start();



// Check if admin is logged in
if (!isset($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle user verification (Approve)
if (isset($_GET['verify'])) {
    $user_id = $_GET['verify'];
    $stmt = $conn->prepare("UPDATE tblUser SET status = 'verified' WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: admin_dashboard.php");
    exit();
}

// Handle user rejection
if (isset($_GET['reject'])) {
    $user_id = $_GET['reject'];
    $stmt = $conn->prepare("UPDATE tblUser SET status = 'rejected' WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: admin_dashboard.php");
    exit();
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tblUser WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: admin_dashboard.php");
    exit();
}

// Handle add new user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $password = md5($_POST['password']);
    
    $stmt = $conn->prepare("INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type) VALUES (?, ?, ?, ?, 'verified', 'customer')");
    $stmt->execute([$username, $email, $password, $fullname]);
    header("Location: admin_dashboard.php");
    exit();
}

// Handle update user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $stmt = $conn->prepare("UPDATE tblUser SET username = ?, email = ?, full_name = ? WHERE user_id = ?");
    $stmt->execute([$_POST['username'], $_POST['email'], $_POST['fullname'], $_POST['user_id']]);
    header("Location: admin_dashboard.php");
    exit();
}

// Get all users
$users = $conn->query("SELECT * FROM tblUser ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ClothingStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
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
            background: rgba(255,255,255,0.2);
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #e67e22;
        }
        
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        
        .section-title {
            margin: 20px 0;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        th {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .status-pending {
            background: #fff3e0;
            color: #ff9800;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-verified {
            background: #e8f5e9;
            color: #4caf50;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-rejected {
            background: #ffebee;
            color: #f44336;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
        }
        
        .btn-verify {
            background: #4caf50;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }
        
        .btn-reject {
            background: #ff9800;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }
        
        .btn-edit {
            background: #2196f3;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            border-radius: 20px;
            animation: slideIn 0.3s;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .modal-content h3 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e67e22;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .modal-buttons button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-submit {
            background: #e67e22;
            color: white;
        }
        
        .btn-cancel {
            background: #ccc;
            color: #333;
        }
        
        .close {
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #999;
        }
        
        .close:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>👑 Admin Dashboard</h2>
        <div class="nav-links">
            <a href="products.php">View Store</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php
        // Calculate statistics
        $totalUsers = $conn->query("SELECT COUNT(*) as count FROM tblUser")->fetch(PDO::FETCH_ASSOC)['count'];
        $pendingUsers = $conn->query("SELECT COUNT(*) as count FROM tblUser WHERE status = 'pending'")->fetch(PDO::FETCH_ASSOC)['count'];
        $verifiedUsers = $conn->query("SELECT COUNT(*) as count FROM tblUser WHERE status = 'verified'")->fetch(PDO::FETCH_ASSOC)['count'];
        ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #ff9800;"><?php echo $pendingUsers; ?></div>
                <div class="stat-label">Pending Verification</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #4caf50;"><?php echo $verifiedUsers; ?></div>
                <div class="stat-label">Verified Customers</div>
            </div>
        </div>
        
        <div class="section-title">
            <h2>Customer Management</h2>
            <button class="btn-add" onclick="openAddModal()">+ Add New Customer</button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Full Name</th>
                    <th>Status</th>
                    <th>Registered On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td>
                        <?php if($user['status'] == 'pending'): ?>
                            <span class="status-pending">⏳ Pending</span>
                        <?php elseif($user['status'] == 'verified'): ?>
                            <span class="status-verified">✓ Verified</span>
                        <?php else: ?>
                            <span class="status-rejected">✗ Rejected</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <?php if($user['status'] == 'pending'): ?>
                            <a href="?verify=<?php echo $user['user_id']; ?>" class="btn-verify" onclick="return confirm('Verify this user?')">✓ Verify</a>
                            <a href="?reject=<?php echo $user['user_id']; ?>" class="btn-reject" onclick="return confirm('Reject this user?')">✗ Reject</a>
                        <?php endif; ?>
                        <button onclick='openEditModal(<?php echo json_encode($user); ?>)' class="btn-edit">✏ Edit</button>
                        <a href="?delete=<?php echo $user['user_id']; ?>" class="btn-delete" onclick="return confirm('Delete this user permanently?')">🗑 Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Add User Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h3>➕ Add New Customer</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="fullname" required>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="add_user" class="btn-submit">Add Customer</button>
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit User Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>✏ Edit Customer</h3>
            <form method="POST" action="">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" id="edit_username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" id="edit_fullname" required>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="update_user" class="btn-submit">Update</button>
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        
        function openEditModal(user) {
            document.getElementById('edit_user_id').value = user.user_id;
            document.getElementById('edit_username').value = user.username;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_fullname').value = user.full_name;
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) {
                closeAddModal();
            }
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>