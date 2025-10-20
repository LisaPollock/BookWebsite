<?php

session_start();

include('dbconn.php');
include('nav.php');
?>

<div class="main2">
<div class="row">
		<div class="col-md-1 col-sm-1">
		</div>

		<div class="col-md-10 col-sm-10">
			<section>
				<form action="addbookcheck.php" method="POST">
					<div class="row">
						<br>
						<div class="col-md-12 col-sm-12">
							<div class="col-md-6 col-sm-6" style="padding-left:0px; padding-right:15px;">
								<label for="title">Book Title:</label><br>
								<input type="text" id="title" name="title" style="width:100%" required>
							</div>

							<div class="col-md-6 col-sm-6" style="padding-left:15px; padding-right:0px;">
								<label for="author">Authors Name:</label><br>
								<input type="text" id="author" name="author" style="width:100%" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 col-sm-12">
							<label for="description">Description:</label><br>
							<input type="text" id="description" name="description" style="width:100%; height:100px" required>
						</div>

					</div>
					<br>

					<div class="row">
						<div class="col-md-6 col-sm-6">
							<label for="image">Image Location:</label><br>
							<input type="text" id="image" name="image" style="width:100%" required>
						</div>

						<div class="col-md-4 col-sm-4">
							<label for="cost">Cost:</label><br>
							<input type="" id="cost" name="cost" style="width:100%" required>
						</div>

						<div class="col-md-2 col-sm-2">
							<label for='status'>Status:</label>
							<select class='form-control' id='status' name="status" style="width:100%" required>
								<option>new</option>
								<option>old</option>
							</select>
						</div>
					</div>
					<br>
					<div class='row'>
						<div class='col-md-10 col-sm-10'></div>
						<div class='col-md-2 col-sm-2'>
							<input type='submit' id='button' value='Add Books' style='width:100%;' required>
						</div>
						<br>
					</div>
				</form>
			</section>
		</div>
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