<?php
include("check_login.php");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <?php include("set_cur.php"); ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LEVEL 19</title>
    <link rel="stylesheet" href="level19.css" />
    <link rel="stylesheet" href="animation.css" />
    <link rel="stylesheet" href="common.css" />
    <script src="level19.js"></script>
    <!-- <script src="common.js"></script> -->
  </head>

  <body>
    <div id="time">
      <span id="level-name">level 19</span>
      <div class="wrapper" id="wrapper1">
        <span><span id="seconds">00</span>:<span id="tens">00</span></span>
      </div>
    </div>
    <div id="main" onmouseleave="gameOver()">
      <div id="butt" class="gover">
        <button onclick="butt1()">start</button>
      </div>
      <div id="div-1" class="gover" onmouseenter="gameOver()"></div>
      <div id="div-2" class="gover" onmouseenter="gameOver()">
        <div id="div-3" class="gover" onmouseenter="gameOver()"></div>
        <div class="Ar_container center1_container">
          <div class="arrow"></div>
        </div>
      </div>
      <div class="kri">
        <div id="div-4" class="gover" onmouseenter="gameOver()">
          <div class="blackSlab-1"></div>
          <div id="div-5" class="gover" onmouseenter="gameOver()">
            <div class="hin">THEY ARE WATCHING YOUR ACTIVITIES !</div>
          </div>
        </div>
      </div>
      <div class="kri2">
        <div id="div-6" class="gover" onmouseenter="gameOver()">
          <div class="Ar_container center_container">
            <div class="arrow"></div>
          </div>
        </div>
        <div id="div-7" class="gover" onmouseenter="gameOver()"></div>
        <div id="finish"><button onclick="finish1()">finish</button></div>
      </div>
    </div>
    <div id="mass">
      <div id="masss"></div>
      <br />
      <div id="option">
        <div onclick="pre()" id="previous" class="comm">
          <img src="previous.png" alt="" />
        </div>
        <div onclick="rel()" id="reload" class="comm">
          <img src="reload.jpg" alt="" />
        </div>
        <div onclick="nex()" id="next" class="comm">
          <img id="im" src="next.jpg" alt="" />
        </div>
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
    <div id="arrow_container">
      <div class="Ar_container right_container">
        <div class="arrow"></div>
        <div class="arrow"></div>
        <div class="arrow"></div>
        <div class="arrow"></div>
      </div>
      <div class="Ar_container left_container">
        <div class="arrow"></div>
        <div class="arrow"></div>
        <div class="arrow"></div>
        <div class="arrow"></div>
      </div>
    </div>
  </body>
</html>
