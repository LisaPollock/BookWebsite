<?php
session_start();
include('dbconn.php');
include('checkuser.php');

if (isset($_SESSION['uname'])) {
$_SESSION['username'] = "Admin";

header('Location: admin.php');

} else {

    header('Location: profile.php');
}
