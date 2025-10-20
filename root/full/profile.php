<?php
session_start();

if ($_SESSION['username'] == 'Admin') {

	header("Location: admin.php");
} else if ($_SESSION['username'] != 'Admin') {

	echo "<!DOCTYPE html>

	<html>
	
	<head>
		<meta charset='utf-8'>
		<meta name='viewport' content='width-device-width'>
		<meta name='description' content='Blossom Books'>
		<meta name='author' content='Lisa Pollock'>
		<title>Blossom Books | Welcome</title>
		<link rel='stylesheet' href='./css/style.css'>
		<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'>
		<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
		<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
		<script src='https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js'></script>
	</head>
	
	<body class='background'>
		<header>
			<div class='containertop'>
			<div class='row'>
			<div class='col-md-4 col-sm-12 col-xs-12'>
			
				<section class='top-nav'>
		
					<nav id='left'>
						<ul style='display:flex;'>
							<li><a href='https://www.youtube.com/channel/UCL820YrpR54usADpW5s4dpw'><img src='./images/Youtube.png'></a></li>
							<li><a href='https://twitter.com/Books2Blossom'><img src='./images/twitter.png'></a></li>
							<li><a href='https://www.facebook.com/profile.php?id=100087741455064'><img src='./images/facebook.jfif'></a></li>
							<li><a href='https://www.instagram.com/blossom_books2022/'><img src='./images/Instagram.jfif'></a></li>
						</ul>
					</nav>
				</section>
			</div>
			<div class='col-md-8 col-sm-12 col-xs-12'>


				<section class='top-nav'>
					<nav>
						<ul>
							<li><a href='index.php'><span class='glyphicon glyphicon-home'></span> Home</a></li>
							<li><a href='about.php'>About</a></li>
							<li><a href='products.php'>Products</a></li>
							<li><a href='order.php'>Order</a></li>
							<li><a href='contact.php'>Contact Us</a></li>
							<li><a href='profile.php'><span class='glyphicon glyphicon-user'></span> Profile</a></li>
							<li><a href='logout.php'><span class='glyphicon glyphicon-log-out'></span> Logout</a></li>
						</ul>
					</nav>
				</section>
			</div>
	
		</header>";

	$uname = $_SESSION['username'];
	$userid = $_SESSION['userid'];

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
		<br>
		<br>
		<div class="row" style="height: 500px;">
			<div class="col-md-3 col-sm-3">
			</div>

			<div class="col-md-6 col-sm-6">
				<?php echo "<h3>Welcome to Blossom Books, $uname.</h3>
                        <br>
                        <h3>Your orders are below</h3>";
				?>


				<table>
					<tr>
						<th>Title</th>
						<th>Cost</th>
					</tr>

					<?php

					include('dbconn.php');

					$GetUserOrders =  "SELECT `title`, `cost` FROM `orders` WHERE `userid` = '$userid'";

					$result = $conn->query($GetUserOrders);

					if (!$result) {
						echo $conn->error;
						exit();
					}

					$GetUserOrders2 = array();
					while ($dbrow = $result->fetch_assoc()) {
						$DisplayOrderedBooks = array_push($GetUserOrders2, $dbrow);
						$DisplayOrderedBooks = $GetUserOrders2;
					}

					$num = 0;

					for ($num; $num < count($GetUserOrders2); $num++) {

						$title = $GetUserOrders2[$num]['title'];
						$cost = $GetUserOrders2[$num]['cost'];

						echo
						"<tr>
			<td>$title</td>
			<td>$cost</td>
			</tr>";
					}

					?>
				</table>
			</div>

			<div class="col-md-3 col-sm-3">
			</div>
		</div>
	</div>
	<footer>
		<p>Blossom Books Copyright &copy; 2022</p>
	</footer>

<?php

}
