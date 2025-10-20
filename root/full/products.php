<!DOCTYPE html>

<?php 
session_start();

include('queries.php');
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

	
	<div class="col-md-12 col-sm-12" style="text-align:center; padding-top:2px; padding-bottom:2px; background-color:#5390C7">
	<br>
		<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for titles..." style="width:60%; height: 50px; font-size:30px;">
	</div>

	<div class="col-md-12 col-sm-12" id="myUL">
		<br>
		<div class='books'>
			<?php

			for ($num = 0; $num < count($AllBooks); $num++) {
				$DisplayAllbooks = $AllBooks[$num];

				$title = $DisplayAllBooks[$num]['title'];
				$author = $DisplayAllBooks[$num]['author'];
				$image = $DisplayAllBooks[$num]['image'];
				$bookid = $DisplayAllBooks[$num]['bookid'];

				echo
				"<li list-style:none;>
					<div class='col-md-3 col-sm-3' id='box'>

						<div class='col-md-12 col-sm-12'>
                            <img src='$image'></img>
                        </div>

                        <div class='col-md-12 col-sm-12'>
                            <h4>$title</h4></a>
                        </div>

						<div class='col-md-12 col-sm-12'>

							<div class='col-md-6 col-sm-6'>
								<a href='product.php?BookId=$bookid'>More Info</a>
							</div>
								
							<div class='col-md-6 col-sm-6'>
								<a href='order.php?BookId=$bookid'>Order Here</a>
							</div>
						</div>
						
						<div class='col-md-12 col-sm-12'>
							<br>
						</div>
					</div>
                </li>
				";
			}

			?>
		</div>
	</div>

</body>

<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</html>

<script>
	function myFunction() {
		// Declare variables
		var input, filter, ul, li, h4, i, txtValue;
		input = document.getElementById('myInput');
		filter = input.value.toUpperCase();
		ul = document.getElementById("myUL");
		li = ul.getElementsByTagName('li');

		// Loop through all list items, and hide those who don't match the search query
		for (i = 0; i < li.length; i++) {
			h4 = li[i].getElementsByTagName("h4")[0];
			txtValue = h4.textContent || h4.innerText;
			if (txtValue.toUpperCase().indexOf(filter) > -1) {
				li[i].style.display = "";
			} else {
				li[i].style.display = "none";
			}
		}
	}
</script>