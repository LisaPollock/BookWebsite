<?php

include('dbconn.php');

if ($conn->connect_error) {
    echo "not connected" . $conn->connect_error;
    exit();
} else {

    $file = fopen("./csv/Books.csv", "r");

    while (($line = fgetcsv($file)) !== false) {

        $title = addslashes($line[0]);
        if ($line[0] == "") $title = "N/A";
        $author = addslashes($line[1]);
        if ($line[1] == "") $authors = "N/A";
        $year = addslashes($line[2]);
        if ($line[2] == "") $year = "2022";
        $description = addslashes($line[3]);
        if ($line[3] == "") $description = "N/A";
        $image = addslashes($line[4]);
        if ($line[4] == "") $image = "./images/Logo.png";
        $price = addslashes($line[5]);
        if ($line[5] == "") $price = "00.00";

        $insertline = "INSERT INTO `books`(`bookid`, `title`, `author`, `year`, `description`, `image`, `cost`) VALUES ('[value-1]','$title','$author','$year','$description','$image','$price')";

        $result = $conn->query($insertline);

        if (!$result) {
            echo "<div> Something went wrong " . $conn->error . "</div> <br><br>";
        } else {
            echo "<div>Line inserted into DB table successful</div> <br><br>";
        }
    }
}
fclose($file);

include('dbconn.php');

if ($conn->connect_error) {
    echo "not connected" . $conn->connect_error;
    exit();
} else {

    $file = fopen("./csv/NewBooks.csv", "r");

    while (($line = fgetcsv($file)) !== false) {

        $bookid = addslashes($line[0]);
        if ($line[0] == "") $bookid = "0";
        $title = addslashes($line[1]);
        if ($line[1] == "") $title = "N/A";
        $author = addslashes($line[2]);
        if ($line[2] == "") $authors = "N/A";
        $year = addslashes($line[3]);
        if ($line[3] == "") $year = "2022";
        $description = addslashes($line[4]);
        if ($line[4] == "") $description = "N/A";
        $image = addslashes($line[5]);
        if ($line[5] == "") $image = "./images/Logo.png";
        $cost = addslashes($line[6]);
        if ($line[6] == "") $cost = "00.00";

        $insertline2 = "INSERT INTO `newbooks`(`bookid`, `title`, `author`, `year`, `description`, `image`, `cost`) VALUES ('$bookid','$title','$author','$year','$description','$image','$cost')";

        $result = $conn->query($insertline2);

        if (!$result) {
            echo "<div> Something went wrong " . $conn->error . "</div> <br><br>";
        } else {
            echo "<div>New Line inserted into DB table successful</div> <br><br>";
        }
    }
}

fclose($file);

include('dbconn.php');

if ($conn->connect_error) {
    echo "not connected" . $conn->connect_error;
    exit();
} else {

    $insertusers = "INSERT INTO `users` (`userid`, `username`, `userpassword`) VALUES ('[value-1]','Admin','Jellybean')";

    $result = $conn->query($insertusers);

    if (!$result) {
        echo "<div> Something went wrong " . $conn->error . "</div> <br><br>";
    } else {
        echo "<div>User inserted into DB table successful</div> <br><br>";
    }
}
