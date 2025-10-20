<?php 
session_start();

include ('nav.php');

?>
<div>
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

				<div class="col-md-3 col-sm-3">
				</div>

				<div class='col-md-6 col-sm-6'>
					<input type='submit' id='button' value='Register' style='width:100%;'>
				</div>

				<div class="col-md-3 col-sm-3">
				</div>

			</div>

</div>

	<footer style="position:fixed;">
		<p>Blossom Books Copyright &copy; 2022</p>
	</footer>
</body>
