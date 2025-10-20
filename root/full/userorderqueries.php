<?php
include('dbconn.php');

$userid = $_SESSION['userid'];

$GetUserOrders =  "SELECT `title`, `cost` FROM `orders` WHERE `userid` = '$userid'";

$result = $conn->query($GetUserOrders);

if (!$result) {
    echo $conn->error;
    exit();
}

$GetUserOrders2 = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayOrderedBooks = array_push($GetUserOrders2, $dbrow);
    $DisplayOrderedBooks = $GetUserOrders2;
}