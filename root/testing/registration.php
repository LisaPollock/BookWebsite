<?php
session_start();

include('nav.php');

?>

<section id="logo">
	<div class="container" id="split">
		<img src="./images/logo.png" id="img">
	</div>
	</div>
</section>

<section>
	<div id="divider"></div>
</section>



<section style='width: 80%;overflow: hidden;margin-left: auto;margin-right: auto; height:546px; text-align:center;'>
	<br>
	<br>
	<br>

	<form action='adduser.php' method='POST'>
		<div class='row'>

			<div class="col-md-3 col-sm-3" style="text-align:end">
				<label for='uname'>Username:</label>
			</div>

			<div class='col-md-6 col-sm-6'>
				<input type='text' id='uname' name='uname' placeholder="Type a Username" style='width:100%' required>
			</div>

			<div class="col-md-3 col-sm-3">
			</div>
		</div>
		<br>
		<br>
		<div class='row'>

			<div class="col-md-3 col-sm-3" style="text-align:end">
				<label for='upass'>Password:</label>
			</div>

			<div class='col-md-6 col-sm-6'>
				<input type='password' id='upass' name='upass' placeholder="Type a Password" style='width:100%' required>
			</div>

			<div class="col-md-3 col-sm-3">
			</div>

		</div>
		<br>
		<br>


		<div class='row'>

			<div class="col-md-3 col-sm-3" style="text-align:end">
				<label for='usericon'>Password:</label>
			</div>

			<div class='col-md-6 col-sm-6'>

				<select style="width:100%" class="custom-select custom-select-lg" name="usericon" id="usericon">
					<option selected>Open this select menu</option>
					<option value="fa-regular fa-bell">One<i class="fa-regular fa-bell"></i></option>
					<option value="2">Two</option>
					<option value="3">Three</option>
					<option value="3">Three</option>
					<option value="3">Three</option>
					<option value="3">Three</option>
					<option value="3">Three</option>
				</select>

			</div>

			<div class="col-md-3 col-sm-3">
			</div>

		</div>
		<br>
		<br>
		<div class='row'>

			<div class="col-md-3 col-sm-3">
			</div>

			<div class='col-md-6 col-sm-6'>
				<input type='submit' id='button' value='Register' style='width:100%;'>
			</div>

			<div class="col-md-3 col-sm-3">
			</div>

		</div>
</section>

<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>
</body>