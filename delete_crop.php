<?php

require 'db_connect.php';

$id = $_GET['id'];

$conn->query("DELETE FROM crops WHERE id='$id'");

header("Location: my_crops.php");

?>