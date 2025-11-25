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
    <title>LEVEL 15</title>
    <link rel="stylesheet" href="level15.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="level15.js"></script>
    <script src="common.js"></script>
</head>

<body>
    <div id="time">
        <span id="level-name">level 15</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>
    <div id="bboxx">
        <div class="r-1">
            <div id="div-11" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-12" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-13" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-14" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-15" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-16" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-17" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-18" class="gover chess" onmouseover="gameOver1('OK')">
                <div id="finish"><button onclick="finish1()">finish</button></div>
            </div>
        </div>
        <div class="r-2">
            <div id="div-21" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-22" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-23" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-24" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-25" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-26" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-27" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-28" class="gover chess" onmouseover="gameOver()"></div>
        </div>
        <div class="r-3">
            <div id="div-31" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-32" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-33" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-34" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-35" class="gover chess" onmouseover="gameOver1('L')"></div>
            <div id="div-36" class="gover chess" onmouseover="gameOver1('L')"></div>
            <div id="div-37" class="gover chess" onmouseover="gameOver1('L')"></div>
            <div id="div-38" class="gover chess" onmouseover="gameOver()"></div>
        </div>
        <div class="r-4">
            <div id="div-41" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-42" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-43" class="gover chess" onmouseover="gameOver1('D')"></div>
            <div id="div-44" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-45" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-46" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-47" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-48" class="gover chess" onmouseover="gameOver()"></div>
        </div>
        <div class="r-5">
            <div id="div-51" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-52" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-53" class="gover chess" onmouseover="gameOver1('D')"></div>
            <div id="div-54" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-55" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-56" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-57" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-58" class="gover chess" onmouseover="gameOver()"></div>
        </div>
        <div class="r-6">
            <div id="div-61" class="gover chess" onmouseover="gameOver1('U')">
                <div id="butt" class="gover"><button onclick="butt1()">start</button></div>
            </div>
            <div id="div-62" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-63" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-64" class="gover chess" onmouseover="gameOver1('R')"></div>
            <div id="div-65" class="gover chess" onmouseover="gameOver1('U')"></div>
            <div id="div-66" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-67" class="gover chess" onmouseover="gameOver()"></div>
            <div id="div-68" class="gover chess" onmouseover="gameOver()"></div>
        </div>
    </div>
    <div id="main" onmouseleave="gameOver()">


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