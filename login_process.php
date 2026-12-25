<?php
session_start();
require 'db_connect.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check user credentials
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if($user['role']=='seller'){
            header("Location: seller_dashboard.php");
            exit();
        } else if($user['role']=='buyer'){
            header("Location: home.php");
            exit();
        }
    } else {
        echo "<script>alert('❌ Invalid Login'); window.location='login.php';</script>";
    }
}
?>