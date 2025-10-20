<?php
session_start();

include('queries.php');
include('nav.php');

?>

<html>
<section id="showcase">
    <div class="container" id="split">

        <div id="myCarousel" class="carousel slide" data-ride="carousel">

            <br>
            <div class="carousel-inner">
                <div class="item active">
                    <img src="./images/boy.jpg" alt="The Boy at the Back of the Class" id="item">
                    <a href="product.php?BookId=39" class="title">
                        <h3>The Boy at the Back of the Class</h3>
                    </a>
                </div>

                <div class="item">
                    <img src="./images/gruffalo.jpg" alt="Gruffalo" id="item">
                    <a href="product.php?BookId=4" class="title">
                        <h3>The Gruffalo</h3>
                    </a>
                </div>

                <div class="item">
                    <img src="./images/peregrine.jpg" alt="Miss Peregrine's Home for Peculiar Children" id="item">
                    <a href="product.php?BookId=18" class="title">
                        <h3>Miss Peregrine's Home for Peculiar Children</h3>
                    </a>
                </div>

                <div class="item">
                    <img src="./images/eragon.jpg" alt="Eragon" id="item">
                    <a href="product.php?BookId=1" class="title">
                        <h3 class="title">Eragon</h3>
                    </a>
                </div>

                <div class="item">
                    <img src="./images/ring.jpg" alt="Fellowship of the Ring" id="item">
                    <a href="product.php?BookId=50" class="title">
                        <h3>The Lord of the Rings: Fellowship of the Ring</h3>
                    </a>
                </div>
            </div>
            <br>

            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" href="#myCarousel" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>

    </div>
</section>

<section>
    <div id="divider2"></div>
</section>
<div>
    <div class="row">
        <div class="col-md-12 col-sm-12`">
            <div class="row">
                <div class="col-md-3 col-sm-3">
                    <section id="newtitle">
                        <h3 style="color:black">Author of 2022</h3>
                    </section>
                </div>

                <div class="col-md-9 col-sm-9">
                    <h3 style="color:black">New Books for sale</h3>
                </div>
            </div>

        </div>

        <div class="col-md-3 col-sm-3">
            <div class="flex-item" style="background-color:antiquewhite">

                <div class="box">
                    <img id="author" src="./images/shell.jpg">
                    <p><b>At Blossom Books we help to give new authors a head start and so we would like to introduce you to
                            Michelle, our author of 2022! She is the author of the recently released book 'How to look after
                            your hamster'. Michelle was able to release this book with the support of Blossom Books and has
                            already started on her second book titled 'Huskies and their Puppies'</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-9 col-sm-9">

            <?php

            for ($num = 0; $num < count($NewBooks); $num++) {
                $DisplayNewbooks = $NewBooks[$num];

                $title = $DisplayNewBooks[$num]['title'];
                $author = $DisplayNewBooks[$num]['author'];
                $image = $DisplayNewBooks[$num]['image'];
                $bookid = $DisplayNewBooks[$num]['bookid'];

                echo
                "<div class='books'>
                            <div class='col-md-4 col-sm-4' id='box'>
                                <br>
                                <div class='col-md-12 col-sm-12'>
                                    <img src='$image'></img>
                                </div>

                                <div class='col-md-12 col-sm-12'>
                                    <h3>$title</h3>
                                </div>

                                <div class='col-md-12 col-sm-12'>

                                    <div class='col-md-6 col-sm-6'>
                                        <a href='product.php?BookId=$bookid'>More Info</a>
                                    </div>
                                    
                                    <div class='col-md-6 col-sm-6'>
                                        <a href='order.php?BookId=$bookid'>Order Here</a>
                                    </div>
                                </div>
                        </div>
                    </div>";
            }

            ?>

        </div>

    </div>
</div>
</div>
<footer>
    <p>Blossom Books Copyright &copy; 2022</p>
</footer>
</body>

</html>