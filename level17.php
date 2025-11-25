 <?php
include("check_login.php");
?> 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
     <?php include("set_cur.php"); ?>
    <script>uname = "<?php echo $user_data['user_name'];?>";</script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEVEL 17</title>
    <link rel="stylesheet" href="level17.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="common.css">
    <script src="level17.js"></script>
    <!-- <script src="common.js"></script> -->
</head>

<body>
    <div id="time">
        <span id="level-name">level 17</span>
        <div class="wrapper" id="wrapper1">
            <span><span id="seconds">00</span>:<span id="tens">00</span></span>
        </div>
    </div>
    <div id="main" oncontextmenu="window.addEventListener('contextmenu', e => e.preventDefault())" onmouseleave="gameOver()">
        <div id="butt" class="gover"><button onclick="butt1()">start</button></div>
        <div id="kri">
            <div id="div-1" class="gover">
                <div id="step_num">
                    <div>Step : [<span id="step_num_k">0</span>]</div>
                </div>
            </div>
            <div id="res">
                <p>Enter Your Result</p>
                <input type="text" onkeyup="check_res()" autocomplete="off" placeholder="..." id="ans">
            </div>
            <div id="div-2" class="gover">
                <div id="headd">Remember Your Name</div>
            </div>
            <div id="warn">⚠ You Can't Calculate in This Device else game over !!!</div>
            <div onmouseenter="what_name()" onmouseleave="what_name_2()" id="que">?</div>
            <div id="inst">
                <!-- DO you know your username? Enter length of usenname-->
                <p class="texx" id="step_0_que">
                    <span class="word_que">DO</span>
                    <span class="word_que">you</span>
                    <span class="word_que">know</span>
                    <span class="word_que">your</span>
                    <span class="word_que">username <span class="bolld">?</span></span><br>
                    <span class="word_que">Enter</span>
                    <span class="word_que">length</span>
                    <span class="word_que">of</span>
                    <span class="word_que"></span>
                    <span class="word_que">your</span>
                    <span class="word_que">usenname.</span>
                    <span class="word_que"></span>
                    <span class="word_que"></span>
                    <span class="word_que"></span>
                    <span class="word_que"></span>
                    <span class="word_que"></span>
                </p>
                <!-- I think you are good in maths... Enter the square of length of your username. -->
                <p class="texx" id="step_1_que">
                    <span class="word_que bolld">I</span>
                    <span class="word_que">think</span>
                    <span class="word_que">you</span>
                    <span class="word_que">are</span>
                    <span class="word_que">good</span>
                    <span class="word_que">in</span>
                    <span class="word_que">maths <span class="bolld">...</span></span><br>
                    <span class="word_que">Enter</span>
                    <span class="word_que"></span>
                    <span class="word_que">the</span>
                    <span class="word_que">square</span>
                    <span class="word_que">of</span>
                    <span class="word_que">length</span>
                    <span class="word_que">of</span>
                    <span class="word_que">your</span>
                    <span class="word_que">username.</span>
                </p>
                <!-- You can't calculate in this device!!! Now You have to multiply that number by 2-->
                <p class="texx" id="step_2_que">
                    <span class="word_que">You</span>
                    <span class="word_que">can't</span>
                    <span class="word_que">calculate</span>
                    <span class="word_que">in</span>
                    <span class="word_que">this</span>
                    <span class="word_que">device <span class="bolld">!!!</span></span><br>
                    <span class="word_que">Now</span>
                    <span class="word_que">have</span>
                    <span class="word_que"></span>
                    <span class="word_que">to</span>
                    <span class="word_que">multiply</span>
                    <span class="word_que">that</span>
                    <span class="word_que">number</span>
                    <span class="word_que">by</span>
                    <span class="word_que bolld">2</span>
                    <span class="word_que">.</span>
                </p>
                <!--There are 6 step's, have to solve~~~ Now enter the addition of all digits of that number.-->
                <p class="texx" id="step_3_que">
                    <span class="word_que">There</span>
                    <span class="word_que">are</span>
                    <span class="word_que bolld">6</span>
                    <span class="word_que">step's,</span>
                    <span class="word_que">have</span>
                    <span class="word_que">to</span>
                    <span class="word_que">solve <span class="bolld">~~~</span></span><br>
                    <span class="word_que">Now</span>
                    <span class="word_que"></span>
                    <span class="word_que">enter</span>
                    <span class="word_que">the</span>
                    <span class="word_que">addition</span>
                    <span class="word_que">of</span>
                    <span class="word_que">all</span>
                    <span class="word_que">digits</span>
                    <span class="word_que">of</span>
                    <span class="word_que">that</span>
                    <span class="word_que">number.</span>
                </p>
                <!-- ... Do you know current date^^^ Now you have to multiply result by current date.-->
                <p class="texx" id="step_4_que">
                    <span class="word_que bolld">...</span>
                    <span class="word_que">Do</span>
                    <span class="word_que">you</span>
                    <span class="word_que">know</span>
                    <span class="word_que">current</span>
                    <span class="word_que">date <span class="bolld">^^^</span></span><br>
                    <span class="word_que">Now</span>
                    <span class="word_que">you</span>
                    <span class="word_que"></span>
                    <span class="word_que">have</span>
                    <span class="word_que">to</span>
                    <span class="word_que">multiply</span>
                    <span class="word_que">result</span>
                    <span class="word_que">by</span>
                    <span class="word_que">current</span>
                    <span class="word_que">date.</span>
                </p>
                <!-- that's great, I was right you are batter than expected### Repeat step 3 (addition of all digits). -->
                <p class="texx" id="step_5_que">
                    <span class="word_que">that's</span>
                    <span class="word_que">great,</span><br>
                    <span class="word_que bolld">I</span>
                    <span class="word_que">was</span>
                    <span class="word_que">right,</span>
                    <span class="word_que">you</span>
                    <span class="word_que">are</span>
                    <span class="word_que">batter</span>
                    <span class="word_que"></span>
                    <span class="word_que">than</span>
                    <span class="word_que">expected <span class="bolld">###</span></span><br>
                    <span class="word_que">Repeat</span>
                    <span class="word_que">step</span>
                    <span class="word_que bolld">3</span>
                    <span class="word_que">(addition</span>
                    <span class="word_que">of</span>
                    <span class="word_que">all</span>
                    <span class="word_que">digits).</span>
                </p>
                <!-- Wow, Now mutliply your result into length of your username<<< And Don't forgrt to rate this game. -->
                <p class="texx" id="step_6_que">
                    <span class="word_que bolld">Wow,</span><br>
                    <span class="word_que">Don't</span>
                    <span class="word_que">forgrt</span>
                    <span class="word_que">to</span>
                    <span class="word_que">rate</span>
                    <span class="word_que">this</span>
                    <span class="word_que">game <span class="bolld">$$$</span></span><br>
                    <span class="word_que"></span>
                    <span class="word_que">Now</span>
                    <span class="word_que">mutliply</span>
                    <span class="word_que">your</span>
                    <span class="word_que">result</span>
                    <span class="word_que">into</span>
                    <span class="word_que">length</span>
                    <span class="word_que">of</span>
                    <span class="word_que">your</span>
                    <span class="word_que">username.</span>

                </p>
            </div>
        </div>
        <!-- <div id="div-3" class="gover"></div> -->
        <div id="finish"><button onclick="finish1()" id="finish_butt_id">finish</button></div>
    </div>

    <div id="mass">
        <div onclick="won()" id="masss"></div><br>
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