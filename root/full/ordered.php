<!DOCTYPE html>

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

    <?php

    include('dbconn.php');
	error_reporting(E_ALL ^ E_NOTICE);
    if (!isset($_SESSION['userid'])) {

        header('checkuser.php');

    } else {

    $userid = $_SESSION['userid'];

    }

    $bookid2 = $_GET['bookid'];
    $cname2 = $_POST['cname'];
    $caddress2 = $_POST['caddress'];
    $title2 = $_POST['title'];
    $cpost2 = $_POST['cpost'];
    $cost2 = $_POST['cost'];

    $bookid = mysqli_real_escape_string($conn, $bookid2);
    $cname = mysqli_real_escape_string($conn, $cname2);
    $caddress = mysqli_real_escape_string($conn, $caddress2);
    $title = mysqli_real_escape_string($conn, $title2);
    $cpost = mysqli_real_escape_string($conn, $cpost2);
    $cost = mysqli_real_escape_string($conn, $cost2);

    $order =  "INSERT INTO `orders` (`userid`,`customername`, `firstline`, `postcode`, `bookid`, `title`, `cost`) VALUES ('$userid','$cname','$caddress','$cpost','$bookid','$title','$cost')";
    $result = $conn->query($order);

    if (!$result) {
        echo $conn->error;
        exit();
    }

    $deletebooks =  "DELETE FROM `books` WHERE bookid = $bookid";

    $result2 = $conn->query($deletebooks);

    if (!$result2) {
        echo $conn->error;
        exit();
    }

    $deletenewbooks =  "DELETE FROM `newbooks` WHERE bookid = $bookid";

    $result3 = $conn->query($deletenewbooks);

    if (!$result3) {
        echo $conn->error;
        exit();
    }

    if ($result !== false & $result2 !== false & $result3 !== false) {

        echo "
    <div class='container' style='min-height: 500px;'>
    <br><br>
    <h3 style='text-align: center;'>Your Order has been placed, Thank You.</h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer>";

    } else {

        echo "
    <div class='container' style='height: 500px;'>
    <br><br>
    <h3 style='text-align: center;'>Sorry your Order has not been placed, please try again</h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer>";

    }

    ?>