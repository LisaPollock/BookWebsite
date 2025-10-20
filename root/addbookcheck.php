<?php

session_start();

include('dbconn.php');
include('nav.php');

$title2 = $_POST['title'];
$author2 = $_POST['author'];
$description2 = $_POST['description'];
$image2 = $_POST['image'];
$cost2 = $_POST['cost'];
$status2 = $_POST['status'];

$title = mysqli_real_escape_string($conn, $title2);
$author = mysqli_real_escape_string($conn, $author2);
$description = mysqli_real_escape_string($conn, $description2);
$image = mysqli_real_escape_string($conn, $image2);
$cost = mysqli_real_escape_string($conn, $cost2);
$status = mysqli_real_escape_string($conn, $status2);

$Addbook =  "INSERT INTO `books` (`bookid`, `title`, `author`, `description`, `image`, `cost`, `status`) VALUES
('', '$title', '$author', '$description', '$image', '$cost', '$status')";

$result = $conn->query($Addbook);

if (!$result) {
	echo $conn->error;
	exit();
}

if ($result) {

	header( "refresh:2;url=admin.php" ); 
	echo '<br>
	<h4> Book was added successfully </h4>
	<br>
	<h4> You\'ll be redirected in about 2 secs. If not, click <a href="admin.php">here</a>. </h4>';

}