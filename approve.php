<?php
include "db.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $conn->prepare("UPDATE tblUser SET status='verified' WHERE user_id=?");
    $stmt->execute([$id]);

    header("Location: Admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>No User Selected</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins', sans-serif;
            background:linear-gradient(135deg,#f39c12 0%,#e67e22 100%);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            background:white;
            padding:35px;
            border-radius:18px;
            text-align:center;
            box-shadow:0 20px 60px rgba(0,0,0,0.25);
        }

        h2{color:#333;margin-bottom:10px;}
        p{color:#666;margin-bottom:20px;}

        a{
            background:#e67e22;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>No user selected</h2>
    <p>Please go back to the admin page and choose a user to approve.</p>
    <a href="Admin.php">Back to Admin</a>
</div>

</body>
</html>