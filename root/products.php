<!DOCTYPE html>

<?php
session_start();

include('queries.php');
include('nav.php');

?>

<div class="main2">
	<div class="col-md-12 col-sm-12" style="text-align:center; padding-top:2px; padding-bottom:2px; background-color:#5390C7">
		<br>
		<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for titles..." style="width:60%; height: 50px; font-size:30px;">
	</div>

	<div class="row">
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="all">All</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="0001">£0.00 - £0.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="1002">£1.00 - £1.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="2003">£2.00 - £2.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="3004">£3.00 - £3.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="4005">£4.00 - £4.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="5006">£5.00 - £5.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="6007">£6.00 - £6.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="7008">£7.00 - £7.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="8009">£8.00 - £8.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="9010">£9.00 - £9.99</button>
		<button class="btn btn-sm" style="background-color:aquamarine;" data-set="1000">£10.00+</button>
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
				$cost = $DisplayAllBooks[$num]['cost'];
				$data = $cost;

				switch ($data) {

					case ($data >= 00.00 && $data <= 00.99):
						$data = "0001";
						break;
					case ($data >= 1.00 && $data <= 1.99):
						$data = "1002";
						break;
					case ($data >= 2.00 && $data <= 2.99):
						$data = "2003";
						break;
					case ($data >= 3.00 && $data <= 3.99):
						$data = "3004";
						break;
					case ($data >= 4.00 && $data <= 4.99):
						$data = "4005";
						break;
					case ($data >= 5.00 && $data <= 5.99):
						$data = "5006";
						break;
					case ($data >= 6.00 && $data <= 6.99):
						$data = "6007";
						break;
					case ($data >= 7.00 && $data <= 7.99):
						$data = "7008";
						break;
					case ($data >= 8.00 && $data <= 8.99):
						$data2 = "8009";
						break;
					case ($data >= 9.00 && $data <= 9.99):
						$data = "9010";
						break;
					case ($data >= 10.00):
						$data = "1000";
						break;
				}

				echo
				"<li list-style:none;>
					<div class='col-md-3 col-sm-3' id='box' style='border-style:double;' data-group=$data>
						<br>
						<div>
							<div class='col-md-10 col-sm-10'>
                            	<img src='$image'></img>
                        	</div>

							<div class='col-md-2 col-sm-2'>
								<p style='font-size:24px;'>$cost<p>
							</div>
						</div>

                        <div class='col-md-12 col-sm-12'>
                            <h4>$title</h4></a>
                        </div>
						
						<div class='col-md-12 col-sm-12'>

							<div class='col-md-6 col-sm-6'>
								<button class='btn btn-sm'><a href='product.php?BookId=$bookid'>More Info</a></button>
							</div>
								
							<div class='col-md-6 col-sm-6'>
							<button class='btn btn-sm'><a href='order.php?BookId=$bookid'>Order</a></button>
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

<script>
	$(document).ready(function(e) {
		$("[data-set]").click(function(e) {
			if (this.dataset.set == "all") {
				$("[data-group]").show();
				return false;
			}
			var $currentLists = $("[data-group=" + this.dataset.set + "]");
			$("[data-group]").not($currentLists).hide();
			$currentLists.show();
		});
	});
</script>