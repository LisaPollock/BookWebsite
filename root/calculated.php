<head>
    <meta charset="utf-8">
    <meta name="author" content="Lisa P">
    <meta name="Description" content="RSS Calculator">
    <link rel='stylesheet' href='./css/style.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<?php

$f1000 = ($_POST['f1000'] * 1000);
$f3000 = ($_POST['f3000'] * 3000);
$f5000 = ($_POST['f5000'] * 5000);
$f10000 = ($_POST['f10000'] * 10000);
$f30000 = ($_POST['f30000'] * 30000);
$f50000 = ($_POST['f50000'] * 50000);
$f150000 = ($_POST['f150000'] * 150000);
$f500000 = ($_POST['f500000'] * 500000);
$f1500000 = ($_POST['f1500000'] * 1500000);

$totalfood = ($f1000 + $f3000 + $f5000 + $f10000 + $f30000 + $f50000 + $f150000 + $f500000 + $f1500000);

$w1000 = ($_POST['w1000'] * 1000);
$w3000 = ($_POST['w3000'] * 3000);
$w5000 = ($_POST['w5000'] * 5000);
$w10000 = ($_POST['w10000'] * 10000);
$w30000 = ($_POST['w30000'] * 30000);
$w50000 = ($_POST['w50000'] * 50000);
$w150000 = ($_POST['w150000'] * 150000);
$w500000 = ($_POST['w500000'] * 500000);
$w1500000 = ($_POST['w1500000'] * 1500000);

$totalwood = ($w1000 + $w3000 + $w5000 + $w10000 + $w30000 + $w50000 + $w150000 + $w500000 + $w1500000);

$i1000 = ($_POST['i1000'] * 1000);
$i3000 = ($_POST['i3000'] * 3000);
$i5000 = ($_POST['i5000'] * 5000);
$i10000 = ($_POST['i10000'] * 10000);
$i30000 = ($_POST['i30000'] * 30000);
$i50000 = ($_POST['i50000'] * 50000);
$i150000 = ($_POST['i150000'] * 150000);
$i500000 = ($_POST['i500000'] * 500000);
$i1500000 = ($_POST['i1500000'] * 1500000);

$totaliron = ($i1000 + $i3000 + $i5000 + $i10000 + $i30000 + $i50000 + $i150000 + $i500000 + $i1500000);

$s1000 = ($_POST['s1000'] * 1000);
$s3000 = ($_POST['s3000'] * 3000);
$s5000 = ($_POST['s5000'] * 5000);
$s10000 = ($_POST['s10000'] * 10000);
$s30000 = ($_POST['s30000'] * 30000);
$s50000 = ($_POST['s50000'] * 50000);
$s150000 = ($_POST['s150000'] * 150000);
$s500000 = ($_POST['s500000'] * 500000);
$s1500000 = ($_POST['s1500000'] * 1500000);

$totalsilver = ($s1000 + $s3000 + $s5000 + $s10000 + $s30000 + $s50000 + $s150000 + $s500000 + $s1500000);

echo "<div class='col align-self-center'>
        <br>
        <h3>You have $totalfood Food.</h3>
        <br>
        <h3>You have $totalwood Wood.</h3>
        <br>
        <h3>You have $totaliron Iron.</h3>
        <br>
        <h3>You have $totalsilver Silver.</h3>
        </div>";

?>
