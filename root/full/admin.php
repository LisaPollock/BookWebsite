<!DOCTYPE html>

<?php session_start();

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
	<br>
	<br>
	<div class='container' style='min-height: 500px;'>
		<div class="row">

			<div class="col-md-2 col-sm-2">
			</div>

			<div class="col-md-8 col-sm-8">
				<h3>Welcome Admin, Please find orders and comments below.</h3>
			</div>

			<div class="col-md-2 col-sm-2">
			</div>

		</div>


		<div class="row">

			<div class="col-md-6 col-sm-6">
				<h3> Orders </h3>
				<table>
					<tr>
						<th>Order Number</th>
						<th>Customer Name</th>
						<th>First Line</th>
						<th>Postcode</th>
						<th>Title</th>
						<th>Cost</th>

					</tr>

					<?php
					include('allorderqueries.php');

					$num = 0;

					for ($num; $num < count($AllOrders); $num++) {

						$ordernumber = $AllOrders[$num]['orderid'];
						$customername = $AllOrders[$num]['customername'];
						$firstline = $AllOrders[$num]['firstline'];
						$postcode = $AllOrders[$num]['postcode'];
						$title = $AllOrders[$num]['title'];
						$cost = $AllOrders[$num]['cost'];

						echo
						"<tr>
			<td>$orderid</td>
            <td>$customername</td>
            <td>$firstline</td>
            <td>$postcode</td>
			<td>$title</td>
			<td>$cost</td>
			</tr>";
					}

					?>
				</table>
			</div>

			<div class="col-md-5 col-sm-5">
				<h3> Comments </h3>
				<table>
					<tr>
						<th>Comments</th>
					</tr>

					<?php
					include('commentqueries.php');

					$num = 0;

					for ($num; $num < count($Comments); $num++) {

						$comment = $Comments[$num]['comment'];

						echo
						"<tr>
			<td>$comment</td>
			</tr>";
					}

					?>
				</table>
			</div>

			<div class="col-md-1 col-sm-1">
			</div>

		</div>
	</div>
</div>
<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</body>