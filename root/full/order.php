<!DOCTYPE html>

<?php 
session_start();
include ('nav.php');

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

	<?php

	if (isset($_GET['BookId'])) {

		include('orderqueries.php');

		$authors = $DisplayOrderedBooks[0]['author'];

		$author = str_replace("'", "&#39;", $authors);

		$titles = $DisplayOrderedBooks[0]['title'];

		$title = str_replace("'", "&#39;", $titles);

		$cost = $DisplayOrderedBooks[0]['cost'];

		echo "
	<section style='width: 80%;overflow: hidden;margin-left: auto;margin-right: auto;'>
		<form action='ordered.php?bookid=$bookid' method='POST'>
			<div class='row'>

				<div class='col-md-5 col-sm-5'>
					<label for='title' >Book Title:</label><br>
					<input type='text' id='title' name='title' value='$title' style='width:100%' required>
				</div>

				<div class='col-md-5 col-sm-5'>
					<label for='author'>Authors Name:</label><br>
					<input type='text' id='author' name='author' value='$author' style='width:100%' required>
				</div>

				<div class='col-md-2 col-sm-2'>
					<label for='cost'>Cost:</label><br>
					<input type='text' id='cost' name='cost' value='$cost' style='width:100%' required>
				</div>
			
			</div>
			<br>

			<div class='row'>

				<div class='col-md-5 col-sm-5'>
					<label for='cname' >Customers Name:</label><br>
					<input type='text' id='cname' name='cname' placeholder='Type Name Here...' style='width:100%' required>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

				<div class='col-md-2 col-sm-2'>
				</div>
			
			</div>
			<br>

			<div class='row'>

				<div class='col-md-5 col-sm-5'>
					<label for='caddress' >Customers Address:</label><br>
					<input type='text' id='caddress' name='caddress' placeholder='Type First Line of Address Here...' style='width:100%' required>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

				<div class='col-md-2 col-sm-2'>
				</div>
			
			</div>
			<br>

			<div class='row'>

				<div class='col-md-2 col-sm-2'>
					<label for='cpost' >Customers Postcode/Zipcode:</label><br>
					<input type='text' id='cpost' name='cpost' placeholder='Type Postcode/Zipcode Here...' style='width:100%' required>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>
			
			</div>
			<br>

			<div class='row'>

				<div class='col-md-3 col-sm-3'>
					<label for='cnum' >Card Number:</label><br>
					<input type='text' id='cnum' name='cnum' placeholder='Type Card Number Here...' style='width:100%' required>
				</div>

				<div class='col-md-4 col-sm-4'>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>
			
			</div>
			<br>

			<div class='row'>
				<div class='col-md-1 col-sm-1'>
					<label for='exampleFormControlSelect1'>Expiry</label>
					<select class='form-control' id='cexpm' placeholder='Month'>
						<option>Month</option>
						<option>01</option>
						<option>02</option>
						<option>03</option>
						<option>04</option>
						<option>05</option>
						<option>06</option>
						<option>07</option>
						<option>08</option>
						<option>09</option>
						<option>10</option>
						<option>11</option>
						<option>12</option>
					</select>
				</div>
			
				<div class='col-md-1 col-sm-1'>
					<label for='exampleFormControlSelect1'>Date:</label>
					<select class='form-control' id='cexpy' placeholder='Year'>
						<option>Year</option>
						<option>2022</option>
						<option>2021</option>
						<option>2020</option>
						<option>2019</option>
						<option>2018</option>
						<option>2017</option>
						<option>2016</option>
						<option>2015</option>
						<option>2014</option>
						<option>2013</option>
					</select>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

			</div>
			<br>

			<div class='row'>

				<div class='col-md-2 col-sm-2'>
					<label for='ccvv' >C.V.V:</label><br>
					<input type='text' id='ccvv' name='ccvv' placeholder='Type C.V.V Here...' style='width:100%' required>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>

				<div class='col-md-5 col-sm-5'>
				</div>
		
			</div>
			<br>
			
			<div class='row'>

				<div class='col-md-10 col-sm-10'></div>

				<div class='col-md-2 col-sm-2'>
					<input type='submit' id='button' value='Place Order' style='width:100%;' required>
				</div>
				<br><br>
			</div>

		</form>
	</section>
	<br>"
	?>

</body>
<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

<?php
	} else {

		echo "
		<div class='container' style='min-height: 546px;'>
		<br><br>
		<h3 style='text-align: center;'>Please select a book from the products page and click order</h3>
		</div>
		
<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>";
	}
