<?php

$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = 'usbw';
$db     = 'lisa_db';

$conn = new mysqli($dbhost, $dbuser, $dbpass, $db);
   if (mysqli_connect_errno()){
	echo "Failed to connect to MySQL: " . mysqli_connect_error();
	die();
	}

?>