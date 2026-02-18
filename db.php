<?php
date_default_timezone_set("Asia/Kolkata");
$servername = "localhost";
$db = "a13d8fd42_makoonsbanglore";
$username = "a13d8fd42_makoonsbanglore";
$password = "makoons_benga";

$adminurl="https://makoonsbengaluru.com/admin"; 



// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);


// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
