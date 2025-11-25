<?php
if ($_POST['rating'] != 0) {
    $server = "localhost";
    $username = "root";
    $password = "";
    $con = mysqli_connect($server, $username, $password);
    if (!$con) {
        die("failed " . mysqli_connect_errno());
        // echo "<script>alert('0');</script>";
    }
    $rating = $_POST['rating'];
    $rew = $_POST['review'];
    $user = $user_data['user_name'];
    $sql = "INSERT INTO `epiz_32883192_99`.`stars` (`rew`,`ratedIndex`, `datet`, `user_name`) VALUES ('$rew','$rating', current_timestamp(),'$user');";

    // $sql = "INSERT INTO `epiz_32883192_99`.`stars` (`rew`,`ratedIndex`, `datet`) VALUES ('$rew','$rating', current_timestamp());";


    unset($_POST);
    if ($con->connect_error) {
        echo "<script>alert('connect_error');</script>";
    } else {
    }
    if ($con->query($sql) == true) {
    } else {
        echo "ERROR: ";
    }

    $con->close();
}