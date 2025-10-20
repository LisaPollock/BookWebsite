<?php
session_start();

include('clickedqueries.php');
include ('nav.php');

for ($num = 0; $num < count($SelectedBooks); $num++) {
	$DisplaySelectedbooks = $SelectedBooks[$num];

	$title = $DisplaySelectedBooks[$num]['title'];
	$author = $DisplaySelectedBooks[$num]['author'];
	$image = $DisplaySelectedBooks[$num]['image'];
	$bookid = $DisplaySelectedBooks[$num]['bookid'];
	$description = $DisplaySelectedBooks[$num]['description'];
	$cost = $DisplaySelectedBooks[$num]['cost'];

	echo
	                "<div class='main'>
                        <div class='books'>
                            <div class='col-md-12 col-sm-12' id='box'>
								<br>
                                <div class='row'>

                                    <div class='col-md-1 col-sm-1'>

                                    </div>

                                    <div class='col-md-3 col-sm-3'>
                                        <img src='$image' style='height:373px; width:243px'></img>
                                    </div>

                                    <div class='col-md-5 col-sm-5'>
                                        <div class='col-md-12 col-sm-12' id='text'>
                                            <h3>Title: $title</h3>
                                        </div>
                                        
                                        <div class='col-md-12 col-sm-12' id='text'>
                                            <h3>Author: $author</h3><br>
                                        </div>
                                        
                                        <div class='col-md-12 col-sm-12'>
                                            <p>$description<p>
                                        </div>
                                        
                                        <div class='col-md-12 col-sm-12'>

                                            <div class='row'>

                                                <div class='col-md-1 col-sm-1'>

                                                </div>

                                                <div class='col-md-3 col-sm-3'>
                                                    <h3 style='float:left;'>Cost: £$cost</h3>
                                                </div>
                                            
                                                <div class='col-md-4 col-sm-4'>

                                                </div>


                                                <div class='col-md-3 col-sm-3'>
                                                    <h3 style='float:right;'><a href='order.php?BookId=$bookid'>Order</a></h3>
                                                </div>

                                                <div class='col-md-1 col-sm-1'>

                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                        
                                    <div class='col-md-1 col-sm-1'>

                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>";
}

?>

<footer style="position:fixed;">
	<p>Blossom Books Copyright &copy; 2022</p>
</footer>

</body>

</html>