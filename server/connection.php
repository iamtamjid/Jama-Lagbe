
<!-- <?php

$conn = mysqli_connect("localhost", "root","","jama_lagbe")
    or die("Couldn't Connect to Database");

?> -->


<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname="jama_lagbe";

// Create connection
$conn = mysqli_connect($servername, $username, $password,$dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
else{
  //echo 'Connected!';
}
?> 
