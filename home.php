<?php
require 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Home - Smart Agriculture Portal</title>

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

<h1>🌱 Welcome to Smart Agriculture Portal</h1>

<p>Buy fresh crops directly from farmers.</p>

<div class="home-images">

<div class="crop-box">
<img src="images/maize.jpg">
<h3>🌽 Maize</h3>
</div>

<div class="crop-box">
<img src="images/wheat.jpg">
<h3>🌾 Wheat</h3>
</div>

<div class="crop-box">
<img src="images/tomato.jpg">
<h3>🍅 Tomato</h3>
</div>

<div class="crop-box">
<img src="images/onion.jpg">
<h3>🧅 Onion</h3>
</div>

<div class="crop-box">
<img src="images/potato.jpg">
<h3>🥔 Potato</h3>
</div>

<div class="crop-box">
<img src="images/rice.jpg">
<h3>🌾 Rice</h3>
</div>

</div>

</div>

</body>
</html>