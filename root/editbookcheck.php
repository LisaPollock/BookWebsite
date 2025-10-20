<?php

session_start();

include('dbconn.php');
include('nav.php');

$bookid = $_GET['bookid'];
$status2 = $_POST['status'];
$cost2 = $_POST['cost'];
$title2 = $_POST['title'];
$author2 = $_POST['author'];
$description2 = $_POST['description'];
$image2 = $_POST['image'];

$status = "'$status2'";
$cost = "'$cost2'";
$title = "'$title2'";
$author = "'$author2'";
$description = "'$description2'";
$image = "'$image2'";

$Editbook =  "UPDATE `books` SET `title` = $title, `author` = $author, `description` = $description, `image` = $image, `cost` = $cost, `status` = $status WHERE `bookid` = $bookid";

$result = $conn->query($Editbook);

if ($result) {

	header( "refresh:2;url=admin.php" ); 
    echo "
    <div class='main2'>
   	<br><h4>Book has been edited successfully</h4>

    <br><h3> You'll be redirected back to admin features in about 2 seconds, If not, click <a href='admin.php'>here</a>. </h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer>";

}