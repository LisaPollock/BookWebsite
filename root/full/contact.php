<?php 
session_start();

include ('nav.php');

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

	<section>	

	<section id="contactback">
	<br>
	<br>
		<div id="contact">
			<div class="row">
				<div class="col-md-7 col-sm-7" id="height" class="contactaddress">
					<h2>Address</h2>
					<h3>Blossom Books</h3>
					<h3>Unit 4, Spectrum Centre</h3>
					<h3>Shankill Road</h3>
					<h3>Belfast</h3>
				</div>

				<div class="col-md-5 col-sm-5" class="contactauto">
					<iframe class="contactauto"
						src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d1155.4802278729048!2d-5.955023544553097!3d54.604691777643296!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2suk!4v1666989172973!5m2!1sen!2suk"
						style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
					</iframe>
				</div>
			</div>
			<br>

			<div class="row">
				<div class="col-md-12 col-sm-12">
					<div class="col-md-4 col-sm-4" id="block"><h4>Phone Number: 07522743678</h4>
					</div>

					<div class="col-md-4 col-sm-4">
					</div>

					<div class="col-md-4 col-sm-4">
					</div>
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-md-12">
					<div class="col-md-4 col-sm-4" id="block"><h4>Email Address: <a href = "mailto:Info@BlossomBooks.com">info@blossombooks.com</a>
					</div>

					<div class="col-md-4 col-sm-4">
					</div>

					<div class="col-md-4 col-sm-4">
					</div>

					
					<br>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12 col-sm-12">
					<h2>Please feel welcome to leave feedback</h2>
					<form action="addcomment.php" method="post">
						<textarea class="contactauto" id= "comment" name="comment" placeholder="Type here..."
							style="float:left;"></textarea>

							<div class="col-md-12 col-sm-12">
								<br>
							<div class="col-md-12 col-sm-12">

							<input type="submit" style="float: right;">

							<div class="col-md-12 col-sm-12">
								<br>
							<div class="col-md-12 col-sm-12">
					</form>
				</div>
			</div>
			<br>

		</div>
	</section>
	
	<footer>
		<p>Blossom Books Copyright &copy; 2022</p>
	</footer>
</body>

</html>