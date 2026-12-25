<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='seller'){
header("Location: login.php");
exit();
}

$seller_id = $_SESSION['id'];

$result = $conn->query("SELECT * FROM crops WHERE seller_id='$seller_id'");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Crops</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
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
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#2e7d32;
color:white;
}

img{
width:80px;
height:80px;
}

button{
padding:8px 15px;
border:none;
color:white;
cursor:pointer;
border-radius:5px;
}

.edit{
background:#2196f3;
}

.delete{
background:#f44336;
}

</style>

</head>

<body>

<div class="main">

<h1>🌾 My Crops</h1>

<table>

<tr>
<th>Image</th>
<th>Crop Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Action</th>
</tr>

<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td>
<img src="images/<?php echo $row['image']; ?>">
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
₹<?php echo $row['price']; ?>
</td>

<td>
<?php echo $row['quantity']; ?> kg
</td>

<td>

<a href="edit_crop.php?id=<?php echo $row['id']; ?>">
<button class="edit">Edit</button>
</a>

<a href="delete_crop.php?id=<?php echo $row['id']; ?>">
<button class="delete">Delete</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>