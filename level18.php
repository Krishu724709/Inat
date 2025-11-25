 <?php
include("check_login.php");
?>  

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
     <?php include("set_cur.php"); ?> 
    <script>
      uname = "<?php echo $user_data['user_name'];?>";
    </script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LEVEL 18</title>
    <link rel="stylesheet" href="level18.css" />
    <link rel="stylesheet" href="animation.css" />
    <link rel="stylesheet" href="common.css" />
    <script src="level18.js"></script>
    <!-- <script src="common.js"></script> -->
  </head>

  <body>
    <div id="time">
      <span id="level-name">level 18</span>
      <div class="wrapper" id="wrapper1">
        <span><span id="seconds">00</span>:<span id="tens">00</span></span>
      </div>
    </div>
    <div id="main" onmouseleave="gameOver()">
      <!--oncontextmenu="window.addEventListener('contextmenu', e => e.preventDefault())" -->
      <div id="butt" class="gover">
        <button onclick="butt1()">start</button>
      </div>

      <div class="gover" id="div-1" onmouseenter="gameOver()"></div>
      <div class="gover" id="div-2" onmouseenter="gameOver()"></div>
      <div class="gover" id="div-4" onmouseenter="gameOver()">
        <div class="gover" id="div-3" onmouseenter="gameOver()"></div>
      </div>
      <div id="kri">
        <div class="gover" id="div-5" onmouseenter="gameOver()"></div>
        <div
          class="gover"
          onmousemove="unLock(1)"
          onmouseenter="unLock(1)"
          onmouseleave="unLock(0)"
          id="h-div"
        >
          <div id="finish">
            <button onclick="finish1()" id="finish_butt_id">finish</button>
          </div>
        </div>
        <div class="gover" id="div-6" onmouseenter="gameOver()"></div>
        <span id="hint">
          <span id="gradiText1" class="gradiText">
            <span id="no">No</span> <span id="hintt">Hint</span></span
          >
          <span id="emo" onclick="rotaten()">🙃</span>
        </span>
      </div>
    </div>

    <div id="mass">
      <div onclick="won()" id="masss"></div>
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
  </body>
</html>
