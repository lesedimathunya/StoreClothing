<?php
session_start();
include "db.php";

$stmt = $conn->prepare("SELECT * FROM tblUser WHERE status='pending'");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Approval - ClothingStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;}

        body{
            font-family:'Poppins', sans-serif;
            background:#f0f2f5;
        }

        .navbar{
            background:linear-gradient(135deg,#f39c12 0%,#e67e22 100%);
            color:white;
            padding:18px 35px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h2{font-size:24px;}

        .navbar a{
            color:white;
            text-decoration:none;
            background:rgba(255,255,255,0.2);
            padding:8px 16px;
            border-radius:8px;
        }

        .container{
            max-width:1000px;
            margin:40px auto;
            padding:0 20px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:18px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h1{
            color:#333;
            margin-bottom:10px;
        }

        p{
            color:#666;
            margin-bottom:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:14px;
        }

        th{
            background:linear-gradient(135deg,#f39c12 0%,#e67e22 100%);
            color:white;
            padding:14px;
            text-align:left;
        }

        td{
            padding:14px;
            border-bottom:1px solid #eee;
        }

        tr:hover{background:#f9f9f9;}

        .badge{
            background:#fff3e0;
            color:#e67e22;
            padding:5px 12px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
        }

        .approve-btn{
            background:#27ae60;
            color:white;
            padding:8px 14px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }

        .empty{
            text-align:center;
            padding:40px;
            color:#777;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>ClothingStore Admin</h2>
    <a href="admin_login.php">Admin Login</a>
</div>

<div class="container">
    <div class="card">
        <h1>Pending Users</h1>
        <p>Approve new customer registrations before they can log in.</p>

        <?php if(count($users) > 0){ ?>

            <table>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php foreach($users as $row){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["username"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><span class="badge"><?php echo htmlspecialchars($row["status"]); ?></span></td>
                        <td>
                            <a class="approve-btn" href="approve.php?id=<?php echo $row["user_id"]; ?>">
                                Approve
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } else { ?>

            <div class="empty">
                <h3>No pending users found.</h3>
                <p>When new users register, they will appear here for approval.</p>
            </div>

        <?php } ?>

    </div>
</div>

</body>
</html>