<?php
session_start();

include("connection.php");
include("functions.php");


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    //something was posted
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $c_uname;
    // 

    $query = "select * from players where user_name = '$user_name'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $c_uname = 0;
    } else {
        $c_uname = 1;
    }

    // 


    if (!empty($user_name) && !empty($password) && !is_numeric($user_name) && $c_uname) {

        //database me ja sakte hai
        $user_id = random_num(10);
        $query = "insert into players (user_id,user_name,password,email) values ('$user_id','$user_name','$password','$email')";

        mysqli_query($con, $query);

        header("Location: table.php");
        die;
    } else {
        if ($c_uname == 0) {
            echo "<script>alert('this Username is already taken')</script>";
        } else {
            echo "<script>alert('Please enter some valid information!')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            cursor: url(cur_Cwhite_Bred.png) 3 5, auto;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign with me</title>
    <link rel="stylesheet" href="table.css">
    <script src="table.js"></script>
</head>

<body>
    <h3>Sign Up</h3>
    <div class="boxx">
        <div id="fuck" class="forrm">
            <form action="table.php" method="post">
                <label for="email">Enter Your Email</label><br>
                <input type="email" placeholder="Enter Your Email" name="email" class="iput" id="Emel" autocomplete="off" required><br>
                <label for="Username">Enter Your UserName</label><br>
                <input type="text" placeholder="Enter Your UserName" name="user_name" class="iput" id="Uname" autocomplete="off" required><br>
                <label for="password">Create Your Password</label><br>
                <input type="password" onkeyup="checkP()" placeholder="Enter Your Password" name="pname" class="iput" id="Pname1" autocomplete="off" required><br>
                <label for="password">Conform Your Password</label><br>
                <input type="password" onkeyup="checkP()" placeholder="Conform Your Password" name="password" class="iput" id="Pname2" autocomplete="off" required><br>
                <input type="number" name="No" id="No" hidden value="" required>
                <button onclick="checkA()" class="rbtn rr bto" id="btn" type="submit">Registar</button>
                <div onclick="Lon()" class="rr bto" id="redirect" type="submit">Already have an Account?</div>
            </form>
        </div>
    </div>

</body>

</html>