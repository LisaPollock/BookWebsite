<DOCTYPE html>

<?php
session_start();
include('nav.php');
include('dbconn.php');

if (!isset($_SESSION['userid'])) {

    header('checkuser.php');

    
} else {

    $userid = $_SESSION['userid'];
}

$bookid = $_GET['bookid'];
$title2 = $_POST['title'];
$author2 = $_POST['author'];
$cost2 = $_POST['cost'];
$cname2 = $_POST['cname'];
$caddress2 = $_POST['caddress'];
$cpost2 = $_POST['cpost'];

$title = mysqli_real_escape_string($conn, $title2);
$author = mysqli_real_escape_string($conn, $author2);
$cost = mysqli_real_escape_string($conn, $cost2);
$cname = mysqli_real_escape_string($conn, $cname2);
$caddress = mysqli_real_escape_string($conn, $caddress2);
$cpost = mysqli_real_escape_string($conn, $cpost2);

$orderid2 = mt_rand(10000000, 99999999);
$orderid = $orderid2;

$order =  "INSERT INTO `orders` (`orderid`,`userid`,`customername`, `firstline`, `postcode`, `title`, `cost`) VALUES ('$orderid','$userid','$cname','$caddress','$cpost','$title','$cost')";
$result = $conn->query($order);

if (!$result) {
    echo $conn->error;
    exit();
}

$delete =  "DELETE FROM `books` WHERE `bookid` = $bookid";
$result2 = $conn->query($delete);

if (!$result2) {
    echo $conn->error;
    exit();
}

if ($result !== false) {

    header( "refresh:5;url=profile.php" ); 
    echo "
    <div class='main2'>
    <br><br>
    <h3 style='text-align: center;'>Your Order has been placed, Thank You.</h3>
    <h3 style='text-align: center;'>Your Order number is $orderid.</h3>
    <br><h3> You'll be redirected to your profile page in about 5 seconds, If not, click <a href='profile.php'>here</a>. </h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer>";
	
} else {

    header( "refresh:2;url=order.php?bookid=$bookid" ); 
	echo '<div class="main2">
    <br><br>
    <h3 style="text-align: center;">Sorry your Order has not been placed, please try again</h3>
    </div>
    
    <footer>
        <p>Blossom Books Copyright &copy; 2022</p>
    </footer><br><h3> You\'ll be redirected back to the order page in about 2 secs. If not, click <a href="order.php?bookid=$bookid">here</a>. </h3>';

}

?>