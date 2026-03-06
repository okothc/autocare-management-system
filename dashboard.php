<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family: Arial;
            margin:0;
            display:flex;
        }
        .sidebar{
            width:220px;
            background:#667eea;
            color:white;
            height:100vh;
            padding:20px;
        }
        .sidebar a{
            color:white;
            display:block;
            margin:15px 0;
            text-decoration:none;
        }
        .content{
            flex:1;
            padding:40px;
        }
        .card{
            background:#f4f4f4;
            padding:20px;
            margin-bottom:20px;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Autocare</h3>
    <p>Welcome, <?php echo $_SESSION['admin']; ?></p>
    <hr>
    <a href="#">Dashboard</a>
    <a href=<a href="admin/bookings.php">bookings</a>>Bookings</a>
    <a href="#">Services</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>Admin Dashboard</h2>

    <div class="card">
        <h3>Total Bookings</h3>
        <p>0</p>
    </div>

    <div class="card">
        <h3>Total Services</h3>
        <p>0</p>
    </div>
</div>

</body>
</html>