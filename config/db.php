<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","np03cs4a240018","NYdiLL76dg","np03cs4a240018");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
