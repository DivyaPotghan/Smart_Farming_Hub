<?php
require 'db_connect.php';
session_start();

// Get crop and price
$crop = isset($_GET['crop']) ? $_GET['crop'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : 0;

$upi_id = "8788383100@fam";  
$name = "Agro Market";
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment - Smart Agriculture Portal</title>
<link rel="stylesheet" href="css/style.css">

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

/* Main */
.main{
    text-align:center;
    margin-top:30px;
}

/* Payment Card */
.payment-card{
    width:340px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    transition:0.3s;
}

.payment-card:hover{
    transform:scale(1.05);
}

.payment-card h2{
    color:#2e7d32;
}

.payment-card input{
    width:80px;
    padding:8px;
    margin:10px 0;
    text-align:center;
    border-radius:5px;
    border:1px solid #ccc;
}

/* Button */
.payment-card button{
    width:100%;
    padding:12px;
    background:#43a047;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    margin-top:10px;
}

.payment-card button:hover{
    background:#1b5e20;
}

/* Title */
.title{
    color:white;
    font-size:28px;
}
</style>

</head>
<body>

<div class="navbar">
<a href="home.php">🏠 Home</a>
<a href="crops.php">🌾 Crops</a>
<a href="market.php">📍 Market</a>
<a href="payment.php">💳 Payment</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h1 class="title">💳 Secure Payment</h1>

<?php if($crop): ?>
<div class="payment-card">

<h2><?php echo $crop; ?></h2>
<p>Price per kg: ₹<?php echo $price; ?></p>

<label>Quantity (kg)</label><br>
<input type="number" value="1" id="qty" min="1">

<p>Total: ₹<span id="total"><?php echo $price; ?></span></p>

<button onclick="payNow()">📱 Pay with UPI</button>

</div>
<?php else: ?>
<p style="color:white;">No crop selected. Go to <a href="crops.php">Crops Page</a></p>
<?php endif; ?>

</div>

<script>
const price = <?php echo $price; ?>;
const crop = <?php echo json_encode($crop); ?>;
const upi = "<?php echo $upi_id; ?>";
const name = "<?php echo $name; ?>";

const qtyInput = document.getElementById('qty');
const totalSpan = document.getElementById('total');

// update total
qtyInput.addEventListener('input', function(){
    let qty = parseInt(qtyInput.value);
    if(qty < 1) qty = 1;
    totalSpan.textContent = price * qty;
});

// open UPI app
function payNow(){
    let qty = parseInt(qtyInput.value);
    let total = price * qty;

    let upi_link = `upi://pay?pa=${upi}&pn=${name}&am=${total}&cu=INR&tn=${crop}`;

    window.location.href = upi_link;
}
</script>

</body>
</html>