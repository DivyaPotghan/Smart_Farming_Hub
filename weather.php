<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Weather - Agro Portal</title>
<link rel="stylesheet" href="css/style.css">

<style>
body{
    background: linear-gradient(to right, #a8e063, #56ab2f);
    font-family: Arial;
}

/* Navbar */
.navbar{
    background:#2e7d32;
    padding:15px;
    text-align:center;
}
.navbar a{
    color:white;
    margin:10px;
    text-decoration:none;
    font-weight:bold;
}
.navbar a:hover{
    color:yellow;
}

/* Main */
.main{
    text-align:center;
    margin-top:30px;
}

/* Weather Card */
.weather-card{
    width:320px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
    transition:0.3s;
}

.weather-card:hover{
    transform:scale(1.05);
}

.weather-icon{
    font-size:50px;
}

.temp{
    font-size:40px;
    font-weight:bold;
    color:#2e7d32;
}

.details{
    margin-top:15px;
    font-size:16px;
    color:#555;
}
</style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
<a href="home.php">🏠 Home</a>
<a href="crops.php">🌾 Crops</a>
<a href="market.php">📍 Market</a>
<a href="payment.php">💳 Payment</a>
<a href="weather.php">🌦 Weather</a>

<?php if(isset($_SESSION['role']) && $_SESSION['role']=="buyer"): ?>
<a href="buyer_dashboard.php">🛒 Buyer</a>
<?php elseif(isset($_SESSION['role']) && $_SESSION['role']=="seller"): ?>
<a href="seller_dashboard.php">🚜 Seller</a>
<?php endif; ?>

<?php if(isset($_SESSION['user_id'])): ?>
<a href="logout.php">🚪 Logout</a>
<?php else: ?>
<a href="login.php">🔑 Login</a>
<?php endif; ?>
</div>

<div class="main">

<h1 style="color:white;">🌦 Weather Dashboard</h1>
<p style="color:white;">Plan your farming smartly 🌾</p>

<div class="weather-card">

<div class="weather-icon">☀</div>

<div class="temp">33°C</div>

<h3>Sunny Day</h3>

<div class="details">
<p>🌡 Feels like: 35°C</p>
<p>💧 Humidity: 40%</p>
<p>🌬 Wind: 10 km/h</p>
<p>📍 Location: Ahmednagar</p>
</div>

</div>

</div>

</body>
</html>