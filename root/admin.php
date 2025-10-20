<!DOCTYPE html>

<?php session_start();

include('nav.php');
include('queries.php');

?>

<div style="width:90%; margin-left:auto; margin-right:auto;">
	<div class="row">

		<div class="col-md-2 col-sm-2">
		</div>

		<div class="col-md-8 col-sm-8">
			<h3 style="color:black">Welcome Admin, Please find orders and comments below.</h3>
		</div>

		<div class="col-md-2 col-sm-2">
		</div>

	</div>

	<div class="row">

		<div class="col-md-8 col-sm-8">
			<h3 style="color:black"> Orders </h3>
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

					$orderid = $AllOrders[$num]['orderid'];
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

		<div class="col-md-4 col-sm-4">
			<h3 style="color:black"> Comments </h3>
			<table>
				<tr>
					<th >Comments</th>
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

	</div>

	<br>
	<div class="col-md-12 col-sm-12">
			<h3 style="color:black">You can edit or delete books below. To add any new books to the database click here -> <button><a href="addbooks.php">Add Books</a></button></h3>
			<br>
		</div>
	<table>
		<tr>
			<th style="width:5%">BookID</th>
			<th style="width:15%">Title</th>
			<th style="width:15%">Author</th>
			<th style="width:30%">Description</th>
			<th style="width:15%">Image Location</th>
			<th style="width:5%">Cost</th>
			<th style="width:5%">Status</th>
			<th style="width:5%">Edit</th>
			<th style="width:5%">Delete</th>
		</tr>

		<?php
		for ($num = 0; $num < count($AllBooks2); $num++) {
			$DisplayAllbooks2 = $AllBooks2[$num];

			$bookid = $DisplayAllBooks2[$num]['bookid'];
			$title = $DisplayAllBooks2[$num]['title'];
			$author = $DisplayAllBooks2[$num]['author'];
			$description = $DisplayAllBooks2[$num]['description'];
			$image = $DisplayAllBooks2[$num]['image'];
			$cost = $DisplayAllBooks2[$num]['cost'];
			$status = $DisplayAllBooks2[$num]['status'];

			echo "
			<tr>
				<td>$bookid</td>
				<td>$title</td>
				<td>$author</td>
				<td>$description</td>
				<td>$image</td>
				<td>$cost</td>
				<td>$status</td>
				<td><button><a href='editbooks.php?BookId=$bookid'>Edit</a></button></td>
				<td><button><a href='deletebooks.php?BookId=$bookid'>Delete</a></button></td>
			</tr>
			
			";
		}
		?>


	</table>

<br>

</div>

<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</body>