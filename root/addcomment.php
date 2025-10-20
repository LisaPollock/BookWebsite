<?php

session_start();

include('dbconn.php');
include('nav.php');

$comment2 = $_POST['comment'];

$comment = mysqli_real_escape_string($conn, $comment2);

$AddComment =  "INSERT INTO `comments`(`comment`) VALUES ('$comment')";
$result = $conn->query($AddComment);

if (!$result) {
	echo $conn->error;
	exit();
}

?>

<div class='container'>
	<br><br>
	<h3 style='text-align: center;'>Thank you for your comment!</h3>
</div>


<footer style="position:fixed;">
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</body>