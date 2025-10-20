<?php

session_start();

include('nav.php');
include('dbconn.php');

$loginname = $_POST['uname'];
$loginpass = $_POST['upass'];

$checkuser = "SELECT * FROM users WHERE username = '$loginname'";

$result = $conn->query($checkuser);

$userhome = array();

while ($dbrow = $result->fetch_assoc()) {
    $finuser = array_push($userhome, $dbrow);
    $finuser = $userhome;
}

$password = $finuser[0]['userpassword'];

$_SESSION['userid'] = $finuser[0]['userid'];
$_SESSION['username'] = $finuser[0]['username'];

if ($loginpass == $password) {

    if ($_SESSION['username'] == "Admin") {

        header('Location: admin.php');
    } else {

        header('Location: profile.php');
        
    }
} else {

    header("refresh:5;url=login.php");
    echo '<br>
    <br>
	<h4>Password is incorrect, Please try again.</h4>
	<br>
	<h4> You\'ll be redirected in about 5 secs. If not, click <a href="login.php">here</a>. </h4>

    </body>
    <footer style=position:fixed;">
	    <p>Blossom Books Copyright &copy; 2022</p>
    </footer>';
}
