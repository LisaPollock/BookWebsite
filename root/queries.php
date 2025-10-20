<?php

include ('dbconn.php');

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

$GetNewBooks =  "SELECT * FROM `books` WHERE `status` = 'new' ORDER BY RAND()";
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

$GetAllBooks2 =  "SELECT * FROM `books` ORDER BY bookid DESC";
$result = $conn->query($GetAllBooks2);

if (!$result) {
    echo $conn->error;
    exit();
}

$AllBooks2 = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayAllBooks2 = array_push($AllBooks2, $dbrow);
    $DisplayAllBooks2 = $AllBooks2;
}

$GetProfileBooks =  "SELECT * FROM `books` ORDER BY RAND() LIMIT 3";
$result = $conn->query($GetProfileBooks);

if (!$result) {
    echo $conn->error;
    exit();
}

$ProfileBooks = array();
while ($dbrow = $result->fetch_assoc()) {
    $ShowProfileBooks = array_push($ProfileBooks, $dbrow);
    $ShowProfileBooks = $ProfileBooks;
}

?>