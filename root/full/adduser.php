<?php
session_start();
include('dbconn.php');

$uname2 = $_POST['uname'];
$upass2 = $_POST['upass'];

$uname = mysqli_real_escape_string($conn, $uname2);
$upass = mysqli_real_escape_string($conn, $upass2);

$CheckUser = "SELECT * FROM `users` WHERE `username` = '$uname'";

$result = $conn->query($CheckUser);

if (!$result) {
    echo $conn->error;
    exit();
}

$num = $result->num_rows;

if ($num == 0) {

    $AddUser =  "INSERT INTO `users`(`userid`, `username`, `userpassword`) VALUES ('[value-1]','$uname','$upass')";

    $result = $conn->query($AddUser);

    if (!$result) {
        echo $conn->error;
        exit();
    }

    $CheckUser2 = "SELECT * FROM `users` WHERE `username` = '$uname'";

    $result2 = $conn->query($CheckUser2);

    if (!$result2) {
        echo $conn->error;
        exit();
    }

    $Selectedusers = array();
    while ($dbrow = $result2->fetch_assoc()) {
        $PushUsers = array_push($Selectedusers, $dbrow);
        $PushUsers = $Selectedusers;
    }

    $_SESSION['uname'] = $PushUsers[0]['username'];
    $_SESSION['upass'] = $PushUsers[0]['userpassword'];
    $_SESSION['userid'] = $PushUsers[0]['userid'];


    header('Location: signin.php');

} else {

    header('Location: usererror.php');
}
