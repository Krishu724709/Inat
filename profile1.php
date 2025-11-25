<?php
include("check_login.php");
// include("set_cur.php");
?>
<?php
if (isset($_POST['selected_cur']))
    $selected_cur = $_POST['selected_cur'];
else
    $selected_cur = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php include("set_cur.php"); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level Map</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="common.css">
    <script src="profile.js"></script>
</head>

<body>
    <div id="top"><div id="back">
            <input type="button" onclick="redToinat()" value="Back to Main"></input>
            <input type="button" onclick="redTorevi()" value="Review and Rating"></input>
        </div>
        <div id="profile_p"><img src="usr.png" alt=""></div>
        <div id="profile_d">
            <table>
                <tr>
                    <th>Your Name</th>
                    <th><?php echo $user_data['user_name']; ?></th>
                </tr>
                <tr>
                    <td>Achivement</td>
                    <td>17 level</td>
                </tr>
                <tr>
                    <td>Cursor</td>
                    <td><button type="button" onclick="open_cur_options()">Change</button></td>
                </tr>
            </table>

           
            <!--// <div class="user_d">
            //     <div class="p_d p_key">Your Name</div>
            //     <div class="p_d p_data"></div>
            // </div>
            // <div class="user_d">
            //     <div class="p_d p_key">Achivement</div>
            //     <div class="p_d p_data">16 level</div>
            // </div>
            // <div class="user_d">
            //     <div class="p_d p_key">Cursor</div>
            //     <div class="p_d p_data"><button type="button" onclick="open_cur_options()">View</button></div>
            // </div>-->
        </div>
    </div>
    <!-- <div id="main">

    </div> -->

    <!-- codepan wala -->
    <div id="lname">
        <div class="main">
            <div class="container">
                <div class="card"><a href="http://openmovies.42web.io/level1.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 1
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level2.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 2
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level3.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 3
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level4.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 4
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level5.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 5
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level6.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 6
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level7.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 7
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level8.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 8
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level9.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 9
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level10.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 10
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level11.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 11
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level12.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 12
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level13.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 13
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level14.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 14
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level15.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 15
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="card"><a href="http://openmovies.42web.io/level16.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 16
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div> <div class="card"><a href="http://openmovies.42web.io/level17.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 17
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div> 
                        </a>
                      </div>
                      <div class="card"><a href="http://openmovies.42web.io/level18.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 18
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div> 
                        </a>
                      </div>
                        <div class="card"><a href="http://openmovies.42web.io/level19.php" target="_blank">
                        <div class="face face1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa fa-linkedin-square" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="face face2">
                            <div class="content">
                                <h3>
                                    Level 19
                                </h3>
                                <span id="l-1-d" class="discription"></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>

    </div>
    <div id="pop_up">
        <form id="f1" action="profile.php" method="post"><input id='c1' type="number" name="selected_cur" hidden>

            <span onclick="close_cur_options()" id="closee">
                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="48" height="48" viewBox="0 0 48 48">
                    <linearGradient id="hbE9Evnj3wAjjA2RX0We2a_OZuepOQd0omj_gr1" x1="7.534" x2="27.557" y1="7.534" y2="27.557" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#f44f5a"></stop>
                        <stop offset=".443" stop-color="#ee3d4a"></stop>
                        <stop offset="1" stop-color="#e52030"></stop>
                    </linearGradient>
                    <path fill="url(#hbE9Evnj3wAjjA2RX0We2a_OZuepOQd0omj_gr1)" d="M42.42,12.401c0.774-0.774,0.774-2.028,0-2.802L38.401,5.58c-0.774-0.774-2.028-0.774-2.802,0	L24,17.179L12.401,5.58c-0.774-0.774-2.028-0.774-2.802,0L5.58,9.599c-0.774,0.774-0.774,2.028,0,2.802L17.179,24L5.58,35.599	c-0.774,0.774-0.774,2.028,0,2.802l4.019,4.019c0.774,0.774,2.028,0.774,2.802,0L42.42,12.401z"></path>
                    <linearGradient id="hbE9Evnj3wAjjA2RX0We2b_OZuepOQd0omj_gr2" x1="27.373" x2="40.507" y1="27.373" y2="40.507" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#a8142e"></stop>
                        <stop offset=".179" stop-color="#ba1632"></stop>
                        <stop offset=".243" stop-color="#c21734"></stop>
                    </linearGradient>
                    <path fill="url(#hbE9Evnj3wAjjA2RX0We2b_OZuepOQd0omj_gr2)" d="M24,30.821L35.599,42.42c0.774,0.774,2.028,0.774,2.802,0l4.019-4.019	c0.774-0.774,0.774-2.028,0-2.802L30.821,24L24,30.821z"></path>
                </svg>
            </span>
            <div id="Cursur_Heading">Select Cursor</div>
            <div class="mass" id="cur_options">
                <script>
                    selected_cur = <?php echo $cur; ?>;
                </script>
                <div onclick="chenge_cursor(0)" class="cur-img"><img src="cur_Cyellow_Bred.png" alt="cur_Cyellow_Bred"></div>
                <div onclick="chenge_cursor(1)" class="cur-img"><img src="cur_Cwhite_Bred.png" alt="cur_Cwhite_Bred"></div>
                <div onclick="chenge_cursor(2)" class="cur-img"><img src="cur_Caqua_Borange.png" alt="cur_Caqua_Borange"></div>
                <div onclick="chenge_cursor(3)" class="cur-img"><img src="cur_Cblack_Bwhite.png" alt="cur_Cblack_Bwhite"></div>
                <div onclick="chenge_cursor(4)" class="cur-img"><img src="cur_Cblack_Bred.png" alt="cur_Cblack_Bred"></div>

            </div>
        </form>
    </div>

</body>
<style>
    .cur-img:nth-child(<?php echo $cur_m + 2; ?>) {
        background-color: red;
    }
</style>

</html>