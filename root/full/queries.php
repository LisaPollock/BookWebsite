<?php

include ('dbconn.php');

$GetNewBooks =  "SELECT * FROM `newbooks` ORDER BY RAND()";
$result = $conn->query($GetNewBooks);

if (!$result) {
    echo $conn->error;
    exit();
}

$NewBooks = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayNewBooks = array_push($NewBooks, $dbrow);
    $DisplayNewBooks = $NewBooks;
}

$GetAllBooks =  "SELECT * FROM `books` ORDER BY RAND()";
$result = $conn->query($GetAllBooks);

if (!$result) {
    echo $conn->error;
    exit();
}

$AllBooks = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayAllBooks = array_push($AllBooks, $dbrow);
    $DisplayAllBooks = $AllBooks;
}

?>