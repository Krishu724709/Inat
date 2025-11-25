<?php

// insert wala insert wala insert wala insert wala insert wala insert wala insert wala insert wala insert wala insert wala insert wala insert wala
echo "<script>alert('ad');</script>";

if (isset($_POST['uname'])) {
    $server = "localhost";
    $username = "root";
    $password = "";
    $con = mysqli_connect($server, $username, $password);
    if (!$con) {
        die("failed " . mysqli_connect_errno());
        // echo "<script>alert('0');</script>";
    }
    // echo "connect";
    $eml = $_POST['emel'];
    $unm = $_POST['uname'];
    $pdw = $_POST['pname'];
    echo "<script>alert('1');</script>";
    // $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala

    $check_uname = "SELECT `Uname`='$unm' FROM `form`.`ekor` ";
    echo "<script>alert('2');</script>";
    if (!$con->query($check_uname) == true) {
        // echo "<input type='number' name='No1' id='No1' hidden value='1' required>";
        echo "<script>alert('3');</script>";
    } else {
        $sql = "INSERT INTO `form`.`ekor` (`Uname`, `pass`, `time`, `email`) VALUES ('$unm', '$pdw', current_timestamp(), '$eml');";
        // echo $sql;    
        echo "<script>alert('4');</script>";
        $connError = "Fatal error: Uncaught mysqli_sql_exception: Duplicate entry 'sdf' for key 'PRIMARY' in C:\xampp\htdocs\game\ga\putT.php:38 Stack trace: #0 C:\xampp\htdocs\game\ga\putT.php(38): mysqli->query('INSERT INTO `fo...') #1 C:\xampp\htdocs\game\ga\table.php(31): include('C:\\xampp\\htdocs...') #2 {main} thrown in C:\xampp\htdocs\game\ga\putT.php on line 38";
        echo "f " . $con->connect_error . " yg";

        unset($_POST);
        if ($con->connect_error) {
            echo "<script>alert('Nok');</script>";
        } else {
            echo "<script>alert('ok');</script>";
        }
        // $con->query($sql);
        if ($con->query($sql) == true) {
            // echo "insted";
            echo "<script>alert('5');</script>";
        } else {
            echo "ERROR: ";
            echo "<script>alert('6');</script>";
        }

        // echo "<input type='number' name='No1' id='No1' hidden value='' required>";
        // echo "<script>alert('user');</script>";
    }
    echo "<script>alert('9');</script>";
    $con->close();
    // $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala

    // $sql = "INSERT INTO `form`.`ekor` (`Uname`, `pass`, `time`, `email`) VALUES ('$unm', '$pdw', current_timestamp(), '$eml');";
    // // echo $sql;
    // if ($con->query($sql) == true) {
    //     // echo "insted";
    // } else {
    //     echo "ERROR: ";
    // }
    // $con->close();
}


// $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala $username wala


// $uuname = $_POST['uname'];
// $server = "localhost";
// $username = "root";
// $password = "";
// $con = mysqli_connect($server, $username, $password);
// if (!$con) {
//     die("failed " . mysqli_connect_error());
// }
// $check_uname = "SELECT `Uname`='$uuname' FROM `form`.`ekor` ";
// if ($con->query($unm) == true) {
//     echo "<input type='number' name='No' id='No' hidden value=' required>";
// } else {
//     echo "ERROR: ";
// }
// $con->close();
