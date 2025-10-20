<?php

$bookid = $_GET['BookId'];

include ('dbconn.php');

$GetSelectedBooks =  "SELECT * FROM `books` where bookid = $bookid";
$result = $conn->query($GetSelectedBooks);

if (!$result) {
    echo $conn->error;
    exit();
}

$SelectedBooks = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayOrderedBooks = array_push($SelectedBooks, $dbrow);
    $DisplayOrderedBooks = $SelectedBooks;
}

?>