<?php

include('dbconn.php');

if (isset($_SESSION['uname'])) {

$_SESSION['username'] = $_SESSION['uname'];

} else {

$name = mysqli_real_escape_string($conn, $_POST["uname"]);

$checkuser = "SELECT * FROM users WHERE username='$name'";

$result = $conn->query($checkuser);

if (!$result) {
    echo $conn->error;
}

$userhome = array();
while ($dbrow = $result->fetch_assoc()) {
    $finuser = array_push($userhome, $dbrow);
    $finuser = $userhome;
}

    $_SESSION['userid'] = $finuser[0]['userid'];
    $_SESSION['username'] = $finuser[0]['username'];
    
}