<?php

include ('dbconn.php');

$GetComments =  "SELECT * FROM `comments` ";
$result = $conn->query($GetComments);

if (!$result) {
    echo $conn->error;
    exit();
}

$Comments = array();
while ($dbrow = $result->fetch_assoc()) {
    $DisplayComments = array_push($Comments, $dbrow);
    $DisplayComments = $Comments;
}

?>