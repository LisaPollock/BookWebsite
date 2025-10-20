<?php
session_start();

include('nav.php');

if (isset($_SESSION['username'])) {
	header("refresh:2;url=registration.php");

	echo '
	<div class="main2">
 		<br>
		<br>
		<br>
 		<h3 style="text-align: center;">There is already a member with that username.</h3>
 		<br>
 		<h3 style="text-align: center;"> You\'ll be redirected in about 2 secs. If not, click <a href="registration.php">here</a>. </h3>
	</div>
</body>
	<footer>
 		<p>Blossom Books Copyright &copy; 2022</p>
	</footer>';
} else {

	header("refresh:2;url=registration.php");
	echo '
	<div class="main2">
        <br>
		<br>
		<br>
	    <h3 style="text-align: center;">There is already a member with that username.</h3>
		<br>
		<h3 style="text-align: center;"> You\'ll be redirected in about 2 secs. If not, click <a href="registration.php">here</a>. </h3>
	</div>
</body>
    <footer>
	    <p>Blossom Books Copyright &copy; 2022</p>
    </footer>';
}
