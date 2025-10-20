<?php

session_start();

include('dbconn.php');
include('nav.php');

$bookid = $_GET['BookId'];

$GetSelectedBooks =  "SELECT * FROM `books` where bookid = '$bookid'";
$result = $conn->query($GetSelectedBooks);

if (!$result) {
    echo $conn->error;
    exit();
}

$SelectedBooks = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayOrderedBooks = array_push($SelectedBooks, $dbrow);
    $DisplayOrderedBooks = $SelectedBooks;
}

$title2 = $DisplayOrderedBooks[0]['title'];

$authors = $DisplayOrderedBooks[0]['author'];
$author2 = str_replace("'", "&#39;", $authors);

$description2 = $DisplayOrderedBooks[0]['description'];
$image2 = $DisplayOrderedBooks[0]['image'];
$cost2 = $DisplayOrderedBooks[0]['cost'];
$status3 = $DisplayOrderedBooks[0]['status'];

$status2 = "'$status3'";

echo "<div class='main2'>

<div class='row'>
		<div class='col-md-1 col-sm-1'>
		</div>

		<div class='col-md-10 col-sm-10'>
			<section>
				<form action='editbookcheck.php?bookid=$bookid' method='POST'>
					<div class='row'>
						<br>
						<div class='col-md-12 col-sm-12'>
							<div class='col-md-6 col-sm-6' style='padding-left:0px; padding-right:15px;'>
								<label for='title'>Book Title:</label><br>
								<input type='text' id='title' name='title' value='$title2' style='width:100%'>
							</div>

							<div class='col-md-6 col-sm-6' style='padding-left:15px; padding-right:0px;'>
								<label for='author'>Authors Name:</label><br>
								<input type='text' id='author' name='author' value='$author2' style='width:100%'>
							</div>
						</div>
					</div>

					<div class='row'>
						<div class='col-md-12 col-sm-12'>
							<label for='description'>Description:</label><br>
							<input type='text' id='description' name='description' value='$description2' style='width:100%; height:100px'>
						</div>

					</div>
					<br>

					<div class='row'>
						<div class='col-md-6 col-sm-6'>
							<label for='image'>Image Location:</label><br>
							<input type='text' id='image' name='image' value='$image2' style='width:100%'>
						</div>

						<div class='col-md-4 col-sm-4'>
							<label for='cost'>Cost:</label><br>
							<input type='' id='cost' name='cost' value='$cost2' style='width:100%' required>
						</div>

						<div class='col-md-2 col-sm-2'>
							<label for='status'>Status:</label>
							<select class='form-control' id='status' value='$status2' name='status' style='width:100%' required>
								<option>new</option>
								<option>old</option>
							</select>
						</div>
					</div>
					<br>
					<div class='row'>
						<div class='col-md-10 col-sm-10'></div>
						<div class='col-md-2 col-sm-2'>
							<input type='submit' id='button' value='Edit Book' style='width:100%;' required>
						</div>
						<br>
					</div>
				</form>
			</section>
		</div>
	</div>

	<div class='col-md-1 col-sm-1'>
	</div>
</div>"

?>

</div>

<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</body>