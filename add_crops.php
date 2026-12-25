<?php
session_start();
require 'db_connect.php';

$seller_id = $_SESSION['id'];

if(isset($_POST['add_crop'])){

$name = $_POST['name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

move_uploaded_file($temp,"images/".$image);

$check = $conn->query("SELECT * FROM crops WHERE name='$name' AND seller_id='$seller_id'");

if($check->num_rows > 0){
echo "<script>alert('Crop already added');</script>";
}else{
$conn->query("INSERT INTO crops (seller_id,name,price,quantity,image)
VALUES ('$seller_id','$name','$price','$quantity','$image')");
echo "<script>alert('Crop added successfully');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Crop</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, #a8e063, #56ab2f);
    margin:0;
}

.navbar{
    background:#2e7d32;
    padding:15px;
    text-align:center;
}

.navbar a{
    color:white;
    margin:0 15px;
    text-decoration:none;
    font-weight:bold;
}

.container{
    width:350px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    color:#2e7d32;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1b5e20;
}
</style>

</head>
<body>

<div class="navbar">
<a href="home.php">🏠 Home</a>
<a href="seller_panel.php">🚜 Seller Panel</a>
<a href="crops.php">🌾 Crops</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="container">

<h2>🌾 Add Crop</h2>

<form method="POST" enctype="multipart/form-data">

<label>Crop Name</label>
<input type="text" name="name" placeholder="Enter crop name" required>

<label>Price (₹)</label>
<input type="number" name="price" placeholder="Enter price" required>

<label>Quantity (kg)</label>
<input type="number" name="quantity" placeholder="Enter quantity" required>

<label>Upload Image</label>
<input type="file" name="image" required>

<button name="add_crop">➕ Add Crop</button>

</form>

</div>

</body>
</html>