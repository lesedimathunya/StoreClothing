

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'customer') {
    header("Location: login.php");
    exit();
}

// FIX: Use PDO fetch(PDO::FETCH_ASSOC)
$stmt = $conn->prepare("SELECT * FROM tblUser WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .header { background: #4CAF50; color: white; padding: 15px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .logout { background: #f44336; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <h2>User <?php echo htmlspecialchars($userData['full_name']); ?> is logged in</h2>
        <a href="logout.php" class="logout">Logout</a>
    </div>
    
    <div class="user-info">
        <h3>Your Information</h3>
        <table>
            <tr><th>Field</th><th>Value</th></tr>
            <?php foreach($userData as $key => $value): ?>
            <tr>
                <td><?php echo htmlspecialchars($key); ?></td>
                <td><?php echo htmlspecialchars($value); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>