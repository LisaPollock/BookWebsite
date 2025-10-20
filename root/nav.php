<?php 

if (isset($_SESSION['username']) && ($_SESSION['username'] == "Admin")) {

	echo "<!DOCTYPE html>

	<html>
	
	<head>
		<meta charset='utf-8'>
		<meta name='viewport' content='width-device-width, initial-scale=1.0'>
		<meta name='description' content='Blossom Books'>
		<meta name='author' content='Lisa Pollock'>
		<title>Blossom Books | Welcome</title>
		<link rel='stylesheet' href='./css/style.css'>
		<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'>
		<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
		<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
		<script src='https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js'></script>
		<script src='JavaScript/jquery-1.10.2.js' type='text/javascript'></script>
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
							<li><a href='contact.php'>Contact Us</a></li>
                            <li><a href='admin.php'><span class='glyphicon glyphicon-user'></span> Admin</a></li>
							<li><a href='logout.php'><span class='glyphicon glyphicon-log-out'></span> Logout</a></li>
						</ul>
					</nav>
				</section>
			</div>
	
		</header>
		
		<section id='logo'>
       		<div class='container' id='split'>
            	<img src='./images/logo.png' id='img'>
        	</div>
    	</section>

    	<section>
        	<div id='divider2'></div>
    	</section>";

} else if (isset($_SESSION['username']) && ($_SESSION['username'] !== "Admin")) {

	echo "<!DOCTYPE html>

	<html>
	
	<head>
		<meta charset='utf-8'>
		<meta name='viewport' content='width-device-width, initial-scale=1.0'>
		<meta name='description' content='Blossom Books'>
		<meta name='author' content='Lisa Pollock'>
		<title>Blossom Books | Welcome</title>
		<link rel='stylesheet' href='./css/style.css'>
		<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'>
		<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
		<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
		<script src='https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js'></script>
		<script src='JavaScript/jquery-1.10.2.js' type='text/javascript'></script>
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
							<li><a href='contact.php'>Contact Us</a></li>
                            <li><a href='profile.php'><span class='glyphicon glyphicon-user'></span> Profile</a></li>
							<li><a href='logout.php'><span class='glyphicon glyphicon-log-out'></span> Logout</a></li>
						</ul>
					</nav>
				</section>
			</div>
	
		</header>
		
		<section id='logo'>
       		<div class='container' id='split'>
            	<img src='./images/logo.png' id='img'>
        	</div>
    	</section>

    	<section>
        	<div id='divider2'></div>
    	</section>";

} else {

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
						<li><a href='contact.php'>Contact Us</a></li>
                        <li><a href='registration.php'><span class='glyphicon glyphicon-pencil'></span> Register</a></li>
						<li><a href='login.php'><span class='glyphicon glyphicon-log-in'></span> Login</a></li>
						
					</ul>
				</nav>
			</section>
		</div>

	</header>
			
	<section id='logo'>
		<div class='container' id='split'>
	 		<img src='./images/logo.png' id='img'>
 		</div>
	</section>

	<section>
 		<div id='divider2'></div>
	</section>";

}

?>
