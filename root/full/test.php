<?php
session_start();
$temp = "";


//if the username is entered and if the password is entered and if the username is not blank and if the password is not blank
if(isset($_POST['userName']) && isset($_POST['pWord']) && $_POST['userName'] != "" && $_POST['pWord'] != "")
	{
        //if username = string and if password = admin	
		if($_POST['userName'] == "James" && $_POST['pWord'] == "admin"){
			//you are loggedin and session is set to 1
			$_SESSION['loggedin'] = 1;
			//the username is this
			$_SESSION['userName'] = "James";
			//then send it to here in the file structure
			header("Location: aindex.php");
			}
			//else run the error message
			else
			{
				$temp = "<p style = 'color:red'>Username or password not recognised</p>";
				
			}
	//else run the error message	
	}
	else{
		$temp = "<p>Please enter a user name and password</p>";
		
}

?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
		<meta name="description" content="Visit this website for all your comic book needs">
		<meta name="author" content="Matthew Wasson">
		
		<title> Buy and Sell Comic Books </title>
		
		<link rel="stylesheet" href="./css/style.css">
		
	</head>
	
<body>
	<header>
		<div class="container">
			<div id="branding">
				<h1>The Android's Dungeon and Baseball Card Shop</h1>
			</div>
			<nav>
				<ul>
					<li class="current"><a href="index.html">Home</a></li>
					<li><a href="about.html">About</a></li>
					<li><a href="Login.php">Login</a></li>
					<li><a href="news.html">News</a></li>
				</ul>
			</nav>
		</div>
	</header>
	
	<h2>Login for online sales</h2>
		<div class="container">
			<div class="login">
			<h2><?php echo $temp;?></h2>
			<!-- go the post method form on login.php-->
			<form action = "login.php" method = "POST" >
			<!-- sets up the label, boxes and button and their look-->
			<p><label>User name: <input type = "text" name = "userName" /></label></p>
			<p><label>Password: <input type = "password" name = "pWord" /></label></p>
			<input type = "submit" value = "Submit" />
			</form>
			
			</div>
		</div>
	</section>
	
	
	
	
	
	
	
	
	
	
	
	
	
		<footer>
			<p>M Wasson Copyright &copy; 2021</p>
		</footer>
	</body>
</html>