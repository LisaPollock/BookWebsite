<?php

session_start();

include('nav.php');
include('dbconn.php');

$comment2 = $_POST['comment'];

$comment = mysqli_real_escape_string($conn, $comment2);

$AddComment =  "INSERT INTO `comments`(`comment`) VALUES ('$comment')";
$result = $conn->query($AddComment);

if (!$result) {
	echo $conn->error;
	exit();
}

?>
<div class="wrapper">
	<section id="logo">
		<div class="container" id="split">
			<img src="./images/logo.png" id="img">
		</div>

	</section>

	<section>
		<div id="divider"></div>
	</section>

	<div class='container' style='height: 500px;'>
		<br><br>
		<h3 style='text-align: center;'>Thank you for your comment!</h3>
	</div>
</div>

<footer class="footer">
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>