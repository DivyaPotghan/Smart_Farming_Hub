<?php
require 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Buyer Dashboard</title>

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

<h1>👋 Welcome Buyer</h1>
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
<p>Buy fresh crops directly from farmers.</p>

<div class="cards">

<div class="card">
<h3>🥕 View Crops</h3>
<p>Explore available crops from farmers.</p>
<button onclick="location.href='crops.php'">View Crops</button>
</div>

<div class="card">
<h3>💳 Payment</h3>
<p>Securely pay for your crop orders.</p>
<button onclick="location.href='payment.php'">Pay Now</button>
</div>

<div class="card">
<h3>🌦 Weather</h3>
<p>Check today's weather updates.</p>
<button onclick="location.href='weather.php'">Check Weather</button>
</div>

</div>

</div>

</body>
</html>