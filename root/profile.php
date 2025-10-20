<?php
session_start();

include('queries.php');
include('checkuser.php');

if ($_SESSION['username'] == 'Admin') {

	header("Location: admin.php");
} else if ($_SESSION['username'] != 'Admin') {

	include('nav.php');

	$uname = $_SESSION['username'];
	$userid = $_SESSION['userid'];

?>
	<div class="main2">
		<br>
		<br>
		<div class="row">
			<div class="col-md-3 col-sm-3">
			</div>

			<div class="col-md-6 col-sm-6">
				<?php echo "<h3 style='color: black;'>Welcome to Blossom Books, $uname.</h3>
                        <br>
                        <h3 style='color: black;'>Your orders are below</h3>";
				?>


				<table>
					<tr>
						<th>Order Number</th>
						<th>Title</th>
						<th>Cost</th>
					</tr>

					<?php

					include('dbconn.php');

					$GetUserOrders =  "SELECT `orderid`,`title`,`cost` FROM `orders` WHERE `userid` = '$userid'";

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
						$orderid = $GetUserOrders2[$num]['orderid'];

						echo
						"<tr>
			<td>$orderid</td>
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


		<br>
		<br>
		<div class="col-md-12 col-sm-12">
			<h4 style='color: black;'>Some book suggestions are below.</h4>
			<br>
			<br>
			<div class="books">

				<?php
				for ($num = 0; $num < count($ProfileBooks); $num++) {
					$ShowProfileBooks = $ProfileBooks[$num];

					$title = $ShowProfileBooks['title'];
					$author = $ShowProfileBooks['author'];
					$image = $ShowProfileBooks['image'];
					$bookid = $ShowProfileBooks['bookid'];

					echo "<div class='col-md-4 col-sm-4' id='box'>

							<div class='col-md-12 col-sm-12'>
								<img src='$image'></img>
							</div>

							<div class='col-md-12 col-sm-12'>
								<h3>$title</h3>
							</div>

							<div class='col-md-12 col-sm-12'>

								<div class='col-md-6 col-sm-6'>
									<a href='product.php?BookId=$bookid'>More Info</a>
								</div>
						
								<div class='col-md-6 col-sm-6'>
									<a href='order.php?BookId=$bookid'>Order Here</a>
								</div>
							</div>
						</div>
		";
				}

				?>
			</div>
		</div>
	</div>
	<footer>
		<p>Blossom Books Copyright &copy; 2022</p>
	</footer>

<?php

}
