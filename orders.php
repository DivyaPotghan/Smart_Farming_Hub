<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='seller'){
header("Location: login.php");
exit();
}

$seller_id = $_SESSION['id'];

$sql = "SELECT o.id,o.quantity,o.total_price,o.status,o.order_date,
c.name AS crop_name
FROM orders o
JOIN crops c ON o.crop_id=c.id
WHERE c.seller_id='$seller_id'
ORDER BY o.order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Orders</title>

<style>

body
<a href="market.php">📍 Market Days</a>{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.main{
margin-left:240px;
padding:40px;
}

table{
width:100%;
background:white;
border-collapse:collapse;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

th,td{
padding:15px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#2e7d32;
color:white;
}

button{
padding:6px 12px;
border:none;
border-radius:5px;
cursor:pointer;
color:white;
}

.accept{background:green;}
.reject{background:red;}
.deliver{background:blue;}

</style>

</head>

<body>

<div class="main">

<h1>📦 Orders</h1>

<table>

<tr>
<th>ID</th>
<th>Crop</th>
<th>Quantity</th>
<th>Total Price</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['crop_name']; ?></td>

<td><?php echo $row['quantity']; ?> kg</td>

<td>₹<?php echo $row['total_price']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['order_date']; ?></td>

<td>

<?php if($row['status']=="Pending"){ ?>

<a href="update_order.php?id=<?php echo $row['id']; ?>&status=Accepted">
<button class="accept">Accept</button>
</a>

<a href="update_order.php?id=<?php echo $row['id']; ?>&status=Rejected">
<button class="reject">Reject</button>
</a>

<?php } ?>

<?php if($row['status']=="Accepted"){ ?>

<a href="update_order.php?id=<?php echo $row['id']; ?>&status=Delivered">
<button class="deliver">Delivered</button>
</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>