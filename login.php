<?php

session_start();

include("connection.php");
include("functions.php");


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    //something was posted
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];

    if (!empty($user_name) && !empty($password) && !is_numeric($user_name)) {

        //read from database
        $query = "select * from players where user_name = '$user_name' limit 1";
        $result = mysqli_query($con, $query);

        if ($result) {
            if ($result && mysqli_num_rows($result) > 0) {

                $user_data = mysqli_fetch_assoc($result);

                if ($user_data['password'] === $password) {

                    $_SESSION['user_id'] = $user_data['user_id'];
                    header("Location: http://localhost/game/ga/inat.php");
                    die;
                }
            }
        }

        echo "<script>alert('wrong username or password!')</script>";
    } else {
        echo "<script>alert('wrong username or password!')</script>";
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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login with me</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="login.js"></script>
    <!-- <script src="common.js"></script> -->
</head>

<body>


    <div id="time">
        <span id="level-name">login</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>

    <div id="main" onmouseleave="gameOver()" oncontextmenu="Freset()">
        <!-- <form action="login.php" method="post"> -->
        <div id="comp">
            <div id="butt" class="gover"><button onclick="butt1()">Logging In</button></div>
            <div class="kri">
                <div id="first" class="gover" onmouseenter="gameOver()">
                    <p class="hin hint">Log In</p>
                </div>
                <form action="login.php" method="post">

                    <input class="inn1 inn2" id="innid1" autocomplete="off" placeholder="Enter Your UserName" name="user_name" type="text">
                    <div id="second" class="gover" onmouseenter="gameOver()">
                        <p class="hint" id="hin1">Right Click to Reset</p>
                    </div>
                    <input class="inn1 inn2" id="innid2" placeholder="Enter Your PassCode" name="password" type="password">
                    <div id="third" class="gover" onmouseenter="gameOver()"></div>
                    <button class="inn1 inn11" id="btt">Log In</button>
                </form>
                <button onclick="Sup()" class="inn1 inn12" id="btt1">Sign Up</button>
            </div>
            <div id="finish" class="gover"><button onclick="finish1()">Forgrt PassCode</button></div>
        </div>
        <div id="mobi">
            <!-- <div id="butt" class="gover"><button onclick="butt1()">Logging In</button></div> -->
            <div class="kri">
            <form action="login.php" method="post">
                <input class="inn1 inn2" id="innid1" autocomplete="off" placeholder="Enter Your UserName" name="user_name" type="text">
                <div onclick="butt1()" id="first" class="goverm" onmouseenter="gameOver()">
                    <p class="hin">Log In</p>
                </div>

                <div id="second" class="gover" onmouseenter="gameOver()">
                    <!-- <p class="hint" id="hin1">Enter Your User name</p> --><input class="inn1 inn2" id="innid2" placeholder="Enter Your PassCode" name="password" type="password">
                </div>

                <div id="third" class="gover" onmouseenter="gameOver()">
                    <div id="swit">
                        
                            <button class="inn1" id="btt">Log In</button>
                        </form>
                        <button type="button" onclick="Sup()" class="inn1" id="btt1">Sign Up</button>
                    </div>
                </div>

            </div>
            <div id="finish" class="gover"><button onclick="finish1()">Forgrt PassCode</button></div>
        </div>
        <!-- </form> -->

    </div>



    <div id="mass">
        <div id="masss">Enter UserName</div><br>
        <div class="uss"><input class="inn1 inn2" id="innid3" autocomplete="off" placeholder="Enter Your UserName" type="text"></div>
        <div id="option">
            <div onclick="pre()" id="previous" class="comm"><img src="previous.png" alt=""></div>
            <div onclick="rel()" id="reload" class="comm"><img src="reload.jpg" alt=""></div>
            <div onclick="nex()" id="next" class="comm"><img id="im" src="next.jpg" alt=""></div>
        </div>
    </div>
</body>

</html>