<?php
include("check_login.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WHAT THE ####</title>
    <link rel="stylesheet" href="main.css">
    <script src="main.js"></script>
    <link rel="stylesheet" href="common.css">
    <?php include("set_cur.php");
    ?>
</head>

<body oncontextmenu="location.assign('logout.php');">
    <div id="abs">
        <div id="t">Player name : <span class="bold">
                <?php echo $user_data['user_name']; ?></span><br>
        </div>
        <div id="loog"></div>
        <div id="cr">Made By: KRISHNA GOUR</div>
        <div id="setting" onclick="levmap()"></div>
        <div id="setting1"></div>

    </div>
    <div onclick="prof_page()" id="profile_p"><img src="usr.png" alt=""></div>
    <div id="main">
        <div id="c0" class="cir" onmouseout="dicT('0')" onmouseenter="incT('0')"></div>
        <div id="c1" class="cir" onmouseout="dicT('1')" onmouseenter="incT('1')"></div>
        <div id="c2" class="cir" onmouseout="dicT('2')" onmouseenter="incT('2')"></div>
        <div id="c3" class="cir" onmouseout="dicT('3')" onmouseenter="incT('3')"></div>
        <div id="c4" class="cir" onmouseout="dicT('4')" onmouseenter="incT('4')"></div>
        <div id="c5" class="cir" onmouseout="dicT('5')" onmouseenter="incT('5')"></div>
    </div>
</body>

</html>