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
    <title>LEVEL 13</title>
    <link rel="stylesheet" href="level13.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="level13.js"></script>
    <!-- <script src="common.js"></script> -->
</head>

<body>
    <div id="time">
        <span id="level-name">level 13</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>
    <div id="main" onmouseleave="gameOver()" oncontextmenu="reset13()">
        <div id="butt" class="gover"><button onclick="butt1(), setTimeout(ani, 1000)">
                start</button>
        </div>
        <div class="kri">
            <div onmouseenter="gameOver()" id="div-1" class="gover"></div>
            <div class="kri">
                <div onmouseenter="gameOver()" id="div-2" class="gover"></div>
            </div>
        </div>
        <div class="kri1">
            <div onmouseenter="gameOver()" id="div-3" class="gover"></div>
            <div onmouseenter="gameOver()" id="div-4" class="gover">
                <p class="hin">--..-.- <br><br><br><br><br><br><br> Right click for reset</p>
            </div>
            <p id="turm" class="hin">0</p>
        </div>
        <div class="fin1 finbu" id="finish"><button id="finbut1" onclick="finishbu1()">finish</button></div>
        <div class="fin2 finbu" id="finish"><button id="finbut2" onclick="finishbu2()">finish</button></div>
        <div onmouseenter="gameOver()" id="div-5" class="gover"></div>
    </div>
    <div id="mass">
        <div id="masss"></div><br>
        <div id="option">
            <div onclick="pre()" id="previous" class="comm"><img src="previous.png" alt=""></div>
            <div onclick="rel()" id="reload" class="comm"><img src="reload.jpg" alt=""></div>
            <div onclick="nex()" id="next" class="comm"><img id="im" src="next.jpg" alt=""></div>
        </div>
    </div>
    <!-- <div id="music-effect">
        <audio controls id="au" src=""></audio>
    </div> -->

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