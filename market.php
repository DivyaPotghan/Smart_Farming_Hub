<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Market Schedule - AgroMarketPortal</title>
<link rel="stylesheet" href="style.css">

<style>
body{
    margin:0;
    font-family: Arial;
    background: linear-gradient(to right, #a8e063, #56ab2f);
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

/* Main Box */
.table-box{
    width:85%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    transition:0.3s;
}

.table-box:hover{
    transform:scale(1.02);
}

h2{
    text-align:center;
    color:#2e7d32;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#2e7d32;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

/* Row Hover */
tr:hover{
    background:#e8f5e9;
    cursor:pointer;
}

/* Title */
.title{
    text-align:center;
    color:white;
    font-size:28px;
    margin-top:20px;
}
</style>

</head>

<body>

<div class="navbar">
<a href="index.php">🏠 Home</a>

<?php if(isset($_SESSION['role']) && $_SESSION['role']=="buyer"): ?>
<a href="buyer_panel.php">🛒 Buyer Panel</a>
<?php elseif(isset($_SESSION['role']) && $_SESSION['role']=="seller"): ?>
<a href="seller_panel.php">🚜 Seller Panel</a>
<?php endif; ?>

<a href="crops.php">🌾 Crops</a>
<a href="market.php">📍 Market Days</a>

<?php if(isset($_SESSION['user_id'])): ?>
<a href="logout.php">🚪 Logout</a>
<?php else: ?>
<a href="login.php">🔑 Login</a>
<?php endif; ?>
</div>

<h1 class="title">📍 Weekly Market Schedule</h1>

<div class="table-box">

<h2>बाजार वेळापत्रक</h2>

<table>
<tr>
<th>Day</th>
<th>Market Location</th>
</tr>

<tr>
<td>Monday</td>
<td>Savedi</td>
</tr>

<tr>
<td>Tuesday</td>
<td>Tarakpur</td>
</tr>

<tr>
<td>Wednesday</td>
<td>Market Yard</td>
</tr>

<tr>
<td>Thursday</td>
<td>Balikashram Road</td>
</tr>

<tr>
<td>Friday</td>
<td>Station Road</td>
</tr>

<tr>
<td>Saturday</td>
<td>Shivaji Nagar</td>
</tr>

<tr>
<td>Sunday</td>
<td>Main Bazaar</td>
</tr>

</table>

</div>

</body>
</html>