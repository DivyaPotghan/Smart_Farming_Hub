<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: login.php");
    exit();
}

$seller_id = $_SESSION['id'];

// Query tuchya table structure nusar
$sql = "SELECT p.id, c.name AS crop_name, o.quantity, p.amount, p.payment_date
        FROM payments p
        JOIN orders o ON p.order_id=o.id
        JOIN crops c ON o.crop_id=c.id
        WHERE c.seller_id=$seller_id
        ORDER BY p.payment_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment History</title>
<link rel="stylesheet" href="css/style.css">
<style>
.main{margin-left:240px;padding:40px;}
h1{color:#2e7d32;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;background:white;box-shadow:0 5px 15px rgba(0,0,0,0.2);border-radius:10px;overflow:hidden;}
th, td{padding:15px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#2e7d32;color:white;}
tr:hover{background:#f4f6f9;}
a{color:#2e7d32;text-decoration:none;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="main">
<h1>💳 Payment History</h1>
<table>
<tr>
<th>Crop</th>
<th>Quantity (kg)</th>
<th>Amount (₹)</th>
<th>Payment Date</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>".$row['crop_name']."</td>
        <td>".$row['quantity']."</td>
        <td><a href='payment_details.php?id=".$row['id']."'>".$row['amount']."</a></td>
        <td>".$row['payment_date']."</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='4'>No payments yet</td></tr>";
}
?>
</table>
</div>
</body>
</html>