<?php
session_start();

include('clickedqueries.php');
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

<?php

for ($num = 0; $num < count($SelectedBooks); $num++) {
	$DisplaySelectedbooks = $SelectedBooks[$num];

	$title = $DisplaySelectedBooks[$num]['title'];
	$author = $DisplaySelectedBooks[$num]['author'];
	$image = $DisplaySelectedBooks[$num]['image'];
	$bookid = $DisplaySelectedBooks[$num]['bookid'];
	$description = $DisplaySelectedBooks[$num]['description'];
	$cost = $DisplaySelectedBooks[$num]['cost'];

	echo
	                "<div class='main2'>
                        <div class='books'>
                            <div class='col-md-12 col-sm-12' id='box'>
								<br>

                                <div class='col-md-12 col-sm-12'>
                                    <img src='$image' style='height:373px; width:243px'></img>
                                </div>

                                <div class='col-md-12 col-sm-12' id='text'>
                                    <h3>Title: $title</h3>
                                </div>

                                <div class='col-md-12 col-sm-12' id='text'>
                                    <h3>Author: $author</h3>
                                </div>

                                <div class='col-md-12 col-sm-12'>
                                    <div class='col-md-3 col-sm-3' style='float: none; margin: 0 auto;'>
                                    <p>$description<p>
                                </div>

                                <div class='col-md-12 col-sm-12'>
                                    <div class='col-md-3 col-sm-3' style='float: none; margin: 0 auto;'>
                                        <h3 style='float:left;'>Cost: £$cost</h3>
                                        <h3 style='float:right;'><a href='order.php?BookId=$bookid'>Order</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>";
}

?>

</div>

</body>

<footer>
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</html>