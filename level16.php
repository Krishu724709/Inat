<?php
include("check_login.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php include("set_cur.php"); ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEVEL 16</title>
    <link rel="stylesheet" href="level16.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="level16.js"></script>
    <!-- <script src="common.js"></script> -->
</head>

<body>
    <div id="time">
        <span id="level-name">level 16</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>
    <div id="main" onmouseleave="gameOver()" oncontextmenu="showHint()">
        <div id="butt" class="gover"><button onclick="butt1()">start</button></div>
        <div class="kri">
            <div id="div-1" class="gover" onmouseenter="gameOver()"></div>
            <div id="div-2" class="gover" onmouseenter="gameOver()"></div>
        </div>
        <div id="div-h" class="gover">
            Left
        </div>
        <div id="div-b">
            <div class="d-b" id="u"><button onclick="up()" id="up">U</button></div>
            <div class="d-b" id="l"><button onclick="left()" id="le">L</button></div>
            <div class="d-b" id="r"><button onclick="right()" id="ri">R</button></div>
            <div class="d-b" id="d"><button onclick="down()" id="do">D</button></div>
        </div>
        <div class="kri2">
            <div id="finish"><button onclick="finish1()">finish</button></div>
            <div id="div-5" class="gover" onmouseenter="gameOver()">
                <div id="div-3" class="gover" onmouseenter="gameOver()"></div>
                <div id="w-div" class="gover" onmouseenter="gameOver()"></div>
            </div>
        </div>
    </div>
    <div id="mass">
        <div id="masss"></div><br>
        <div id="option">
            <div onclick="pre()" id="previous" class="comm"><img src="previous.png" alt=""></div>
            <div onclick="rel()" id="reload" class="comm"><img src="reload.jpg" alt=""></div>
            <div onclick="nex()" id="next" class="comm"><img id="im" src="next.jpg" alt=""></div>
        </div>
    </div>

    <div id="loader" onmouseover="setTimeout(ShowM, 2000)">
        <div class="ass">
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
            <div class="dott">
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
                <div class="dots"></div>
            </div>
        </div>
    </div>

</body>

</html>