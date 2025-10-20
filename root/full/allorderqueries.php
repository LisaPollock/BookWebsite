<?php

include ('dbconn.php');

$GetAllOrders =  "SELECT * FROM `orders`";
$result = $conn->query($GetAllOrders);

if (!$result) {
    echo $conn->error;
    exit();
}

$AllOrders = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayAllOrders = array_push($AllOrders, $dbrow);
    $DisplayAllOrders = $AllOrders;
}

?>