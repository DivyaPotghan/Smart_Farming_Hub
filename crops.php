<?php
require 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Crops - Smart Agriculture Portal</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<a href="market.php">📍 Market Days</a>

<div class="sidebar">
<h2>🌾 Agro Portal</h2>
<a href="home.php">🏠 Home</a>
<a href="crops.php">🥕 Crops</a>
<a href="payment.php">💳 Payment</a>
<a href="weather.php">🌦 Weather</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h1>🥕 Available Crops</h1>

<div class="crop-container">

<?php
// Crop data (you can later fetch from database)
$crops = [
['name'=>'Tomato','emoji'=>'🍅','price'=>40,'image'=>'tomato.jpg'],
['name'=>'Onion','emoji'=>'🧅','price'=>30,'image'=>'onion.jpg'],
['name'=>'Potato','emoji'=>'🥔','price'=>25,'image'=>'potato.jpg'],
['name'=>'Maize','emoji'=>'🌽','price'=>20,'image'=>'maize.jpg'],
['name'=>'Wheat','emoji'=>'🌾','price'=>35,'image'=>'wheat.jpg'],
['name'=>'Rice','emoji'=>'🍚','price'=>50,'image'=>'rice.jpg']
];

foreach($crops as $crop){
    echo '<div class="crop-card">';
    echo '<img src="images/'.$crop['image'].'">';
    echo '<h3>'.$crop['emoji'].' '.$crop['name'].'</h3>';
    echo '<p>Price: ₹'.$crop['price'].' / kg</p>';
    echo '<label>Quantity (kg)</label>';
    echo '<input type="number" value="1" min="1">';
    // Buy Now button links to payment.php with crop and price info
    echo '<button onclick="location.href=\'payment.php?crop='.$crop['name'].'&price='.$crop['price'].'\'">Buy Now</button>';
    echo '</div>';
}
?>

</div>

</div>
</body>
</html>