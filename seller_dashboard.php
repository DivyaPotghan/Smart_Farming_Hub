<?php  
session_start();  
require 'db_connect.php';  

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){  
    header("Location: login.php");  
    exit();  
}  
  
$seller_id = $_SESSION['id'];  
  
// Fetch stats  
$totalCrops = $conn->query("SELECT COUNT(*) as total FROM crops WHERE seller_id=$seller_id")->fetch_assoc()['total'];  
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders o JOIN crops c ON o.crop_id=c.id WHERE c.seller_id=$seller_id")->fetch_assoc()['total'];  
$totalEarnings = $conn->query("SELECT SUM(p.amount) as total FROM payments p JOIN orders o ON p.order_id=o.id JOIN crops c ON o.crop_id=c.id WHERE c.seller_id=$seller_id")->fetch_assoc()['total'];  
?>  
  
<!DOCTYPE html>  
<html>  
<head>  
<meta charset="UTF-8">  
<title>Seller Dashboard - SmartAgroHub</title>  
<link rel="stylesheet" href="css/style.css">  

<style>  

body
<a href="market.php">📍 Market Days</a>{  
    margin:0;  
    font-family: Arial, sans-serif;  
    background:#f4f6f9;  
}  
  
.sidebar{  
    width:240px;  
    height:100vh;  
    background:#2e7d32;  
    position:fixed;  
    padding-top:20px;  
}  
  
.sidebar h2{  
    color:white;  
    text-align:center;  
    margin-bottom:40px;  
    font-size:24px;  
}  
  
.sidebar a{  
    display:block;  
    color:white;  
    padding:18px 20px;  
    text-decoration:none;  
    font-size:16px;  
    margin:5px 0;  
    border-radius:5px;  
    transition:0.3s;  
}  
  
.sidebar a:hover{  
    background:#1b5e20;  
}  
  
.main{  
    margin-left:240px;  
    padding:40px;  
}  
  
.main h1{  
    color:#2e7d32;  
    margin-bottom:20px;  
}  
  
.seller-cards{  
    display:flex;  
    flex-wrap:wrap;  
    gap:20px;  
}  
  
.seller-card{  
    flex:1 1 220px;  
    background:white;  
    padding:30px;  
    border-radius:15px;  
    box-shadow:0 5px 15px rgba(0,0,0,0.2);  
    text-align:center;  
    transition:0.3s;  
}  
  
.seller-card:hover{  
    transform:translateY(-5px);  
    box-shadow:0 10px 25px rgba(0,0,0,0.3);  
}  
  
.seller-card h3{  
    color:#2e7d32;  
    margin-bottom:10px;  
    font-size:20px;  
}  
  
.seller-card p{  
    color:#555;  
    font-size:18px;  
}  

</style>  
</head>  

<body>  

<div class="sidebar">  

<h2>👨‍🌾 Seller Panel</h2>  

<a href="seller_dashboard.php">🏠 Dashboard</a>  

<a href="add_crops.php">➕ Add Crops</a>  

<a href="my_crops.php">🌾 My Crops</a>  

<a href="orders.php">📦 Orders</a>  

<a href="payment_history.php">💳 Payment History</a>  

<a href="logout.php">🚪 Logout</a>  

</div>  


<div class="main">  

<h1>👨‍🌾 Welcome, Seller!</h1>  
<?php
$user_id = $_SESSION['id'] ?? $_SESSION['user_id'];

if(isset($_POST['save_address'])){
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $conn->query("UPDATE users SET address='$address' WHERE id='$user_id'");
    echo "<script>alert('Address Saved Successfully');</script>";
}

$result = $conn->query("SELECT address FROM users WHERE id='$user_id'");
$row = $result->fetch_assoc();
?>
<div class="seller-cards">  

<div class="seller-card">  
<h3>➕ Total Crops</h3>  
<p><?php echo $totalCrops; ?></p>  
</div>  
  
<div class="seller-card">  
<h3>📦 Total Orders</h3>  
<p><?php echo $totalOrders; ?></p>  
</div>  
  
<div class="seller-card">  
<h3>💳 Total Earnings</h3>  
<p>₹<?php echo $totalEarnings ? $totalEarnings : 0; ?></p>  
</div>  
  
<div class="seller-card">  
<h3>📊 Reports</h3>  
<p>View sales reports</p>  
</div>  

</div>  
</div>  

</body>  
</html>