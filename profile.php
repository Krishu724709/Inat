 <?php
include("check_login.php");
// include("set_cur.php");
?>
<?php
$total_level = 18;
if (isset($_POST['selected_cur']))
    $selected_cur = $_POST['selected_cur'];
else
    $selected_cur = 0;
?> 
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <?php include("set_cur.php"); ?> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Level Map</title>
  <link rel="stylesheet" href="profile.css" />
  <link rel="stylesheet" href="common.css" />
  <script src="profile.js"></script>
  <style>
    .cur-img:nth-child(<?php echo $cur; ?>) {
      /* .cur-img:nth-child(2) { */
      background-color: red;
    }

    <?php for($i=1; $i<=$total_level; $i++) {
      ?>.container .card: nth-child(<?php echo $i; ?>) .icon {
        /* .container .card:nth-child(2) .icon { */
        background: url("images/level_ss/L-img-<?php echo $i;?>.png");
        background-size: 150px;
        background-position: center top;
      }

      <?php
    }

    ?>
  </style>
</head>

<body>
  <div id="top">
    <div id="back">
      <div class="back_to_main" onclick="redToinat()" onmouseenter="mouseEn()">
        <div id="ci1" class="cir1 cir">
          <div id="ci2" class="cir2 cir">
            <div id="ci3" class="cir3 cir">
              <div id="ci4" class="cir4 cir"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- <input type="button" onclick="redToinat()" value="(="></input> -->
      <!-- <input type="button" onclick="redTorevi()" value="Review and Rating"></input> -->
      <!-- <input type="button" onclick="redToinat()" value="logout"></input> -->
    </div>
    <div id="profile_p">
      <img src="usr.png" alt="" />
      <span class="shadow_text_1" id="user_name_text">
        Krishna (1/18 Levels)
        <!-- :<span id="edit_ico" onclick="edit_mode()"> &#9998; </span>:  -->
      </span>
    </div>
    <div id="profile_d">
      <table>
        <tr>
          <th>Your Name</th>
          <th>
            <?php echo $user_data['user_name']; ?>
          </th>
        </tr>
        <tr>
          <td>Achivement</td>
          <td>
            1<b> / </b>
            <?php echo $total_level; ?>
            level
          </td>
        </tr>
        <tr>
          <td>Cursor</td>
          <td>
            <button type="button" onclick="open_cur_options()  ">
              Change
            </button>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <!-- <div id="main">

    </div> -->

  <!-- codepan wala -->
  <div id="lname">
    <div class="main">
      <div class="container">
        <?php for($i=1;$i<=$total_level;$i++){ ?>
        <div class="card" onclick="redTolevel(<?php echo $i; ?>)">
          <!-- <div class="card" onclick="redTolevel(3)"> -->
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
                Level
                <?php echo $i; ?>
              </h3>
              <span id="l-1-d" class="discription"></span>
            </div>
          </div>
        </div>
        <?php }?>
      </div>
    </div>
  </div>
  <div id="pop_up">
    <form id="f1" action="profile.php" method="post">
      <input id="c1" type="number" name="selected_cur" hidden />

      <span onclick="close_cur_options()" id="closee">
        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="48" height="48" viewBox="0 0 48 48">
          <linearGradient id="hbE9Evnj3wAjjA2RX0We2a_OZuepOQd0omj_gr1" x1="7.534" x2="27.557" y1="7.534" y2="27.557"
            gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#f44f5a"></stop>
            <stop offset=".443" stop-color="#ee3d4a"></stop>
            <stop offset="1" stop-color="#e52030"></stop>
          </linearGradient>
          <path fill="url(#hbE9Evnj3wAjjA2RX0We2a_OZuepOQd0omj_gr1)"
            d="M42.42,12.401c0.774-0.774,0.774-2.028,0-2.802L38.401,5.58c-0.774-0.774-2.028-0.774-2.802,0	L24,17.179L12.401,5.58c-0.774-0.774-2.028-0.774-2.802,0L5.58,9.599c-0.774,0.774-0.774,2.028,0,2.802L17.179,24L5.58,35.599	c-0.774,0.774-0.774,2.028,0,2.802l4.019,4.019c0.774,0.774,2.028,0.774,2.802,0L42.42,12.401z">
          </path>
          <linearGradient id="hbE9Evnj3wAjjA2RX0We2b_OZuepOQd0omj_gr2" x1="27.373" x2="40.507" y1="27.373" y2="40.507"
            gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#a8142e"></stop>
            <stop offset=".179" stop-color="#ba1632"></stop>
            <stop offset=".243" stop-color="#c21734"></stop>
          </linearGradient>
          <path fill="url(#hbE9Evnj3wAjjA2RX0We2b_OZuepOQd0omj_gr2)"
            d="M24,30.821L35.599,42.42c0.774,0.774,2.028,0.774,2.802,0l4.019-4.019	c0.774-0.774,0.774-2.028,0-2.802L30.821,24L24,30.821z">
          </path>
        </svg>
      </span>
      <div id="Cursur_Heading">Select Cursor</div>
      <div class="mass" id="cur_options">
        <script>
           selected_cur =  <? php echo $cur_m + 2;?>; 
          // selected_cur = 2;
        </script>
        <div onclick="chenge_cursor(0)" class="cur-img">
          <img src="cur_Cyellow_Bred.png" alt="cur_Cyellow_Bred" />
        </div>
        <div onclick="chenge_cursor(1)" class="cur-img">
          <img src="cur_Cwhite_Bred.png" alt="cur_Cwhite_Bred" />
        </div>
        <div onclick="chenge_cursor(2)" class="cur-img">
          <img src="cur_Caqua_Borange.png" alt="cur_Caqua_Borange" />
        </div>
        <div onclick="chenge_cursor(3)" class="cur-img">
          <img src="cur_Cblack_Bwhite.png" alt="cur_Cblack_Bwhite" />
        </div>
        <div onclick="chenge_cursor(4)" class="cur-img">
          <img src="cur_Cblack_Bred.png" alt="cur_Cblack_Bred" />
        </div>
      </div>
    </form>
  </div>
</body>

</html>