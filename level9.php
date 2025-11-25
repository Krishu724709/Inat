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
    <title>LEVEL 9</title>
    <link rel="stylesheet" href="level9.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="level9.js"></script>
    <script src="common.js"></script>
</head>

<body>
    <div id="time">
        <span id="level-name">level 9</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>
    <div id="main" onmouseleave="">
        <div id="butt" class="gover"><button onclick="butt1()">start</button></div>
        <div id="div-1" onmouseenter="gameOver()" class="gover">
            <div id="div-4" onmouseenter="gameOver()" class="gover"></div>
        </div>
        <div id="kri">
            <div id="div-2" onmouseenter="gameOver()" class="gover">
                <p class="hin">THINK</p>
            </div>
            <div id="div-3" onmouseenter="gameOver()" class="gover">
                <p class="hin">OUT</p>
            </div>
        </div>
        <div id="div-5" onmouseenter="gameOver()" class="gover"></div>
        <div id="kri-1">
            <div id="div-6" onmouseenter="gameOver()" class="gover"></div>
            <div id="div-7" onmouseenter="gameOver()" class="gover"></div>
            <div id="div-9" onmouseenter="gameOver()" class="gover">
                <p class="hin">OUT OF</p>
            </div>
            <div id="ass">
                <div id="finish"><button onclick="finish1()">finish</button></div>
                <div id="div-8" onmouseenter="gameOver()" class="gover">
                    <p class="hin">THE BOX</p>
                </div>
            </div>
        </div>
        <div id="i-div" onmouseenter="setTimeout(gameOver, 300)"></div>
    </div>
    <div id="mass">
        <div id="masss">sm</div><br>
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