<?php

require 'db_connect.php';

$id = $_GET['id'];

$crop = $conn->query("SELECT * FROM crops WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$conn->query("UPDATE crops SET
name='$name',
price='$price',
quantity='$quantity'
WHERE id='$id'");

header("Location: my_crops.php");

}

?>

<h2>Edit Crop</h2>

<form method="POST">

Crop Name  
<input type="text" name="name" value="<?php echo $crop['name']; ?>"><br><br>

Price  
<input type="number" name="price" value="<?php echo $crop['price']; ?>"><br><br>

Quantity  
<input type="number" name="quantity" value="<?php echo $crop['quantity']; ?>"><br><br>

<button name="update">Update Crop</button>

</form>