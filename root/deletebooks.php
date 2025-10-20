<?php

session_start();

include('dbconn.php');
include('nav.php');

$bookid = $_GET['BookId'];

$Deletebook =  "DELETE FROM `books` WHERE `bookid` = '$bookid'";

$result = $conn->query($Deletebook);

if (!$result) {
	echo $conn->error;
	exit();
}

if ($result) {

	header( "refresh:2;url=admin.php" ); 
    echo "
    <div class='main2'>
   	<br><h4>Book has been deleted successfully</h4>

    <br><h3> You'll be redirected back to admin features in about 2 seconds, If not, click <a href='admin.php'>here</a>. </h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer>";

}