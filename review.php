<?php
include("check_login.php");

$server = "localhost";
$username = "root";
$password = "";
$db = "epiz_32883192_99";
$con = mysqli_connect($server, $username, $password, $db);
if (!$con) {
    die("failed " . mysqli_connect_errno());
    // echo "<script>alert('0');</script>";
}
// mysqli_query($con, "");
$ratings = mysqli_query($con, "SELECT * FROM `stars` ORDER BY `stars`.`datet` DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>review ....</title>
    <link rel="stylesheet" href="review.css">
    <link rel="stylesheet" href="common.css">
    <script defer src="review.js"></script>
    <?php include("set_cur.php");
    ?>
</head>
<!-- 1	5	2023-11-23 12:25:02	asdd	asd 



// Get the ratings from the database
$ratings = mysqli_query($db, "SELECT * FROM ratings");

// Loop through the ratings and display them in the table
while ($rating = mysqli_fetch_assoc($ratings)) {

  // Display the rating information
  echo "<tr>";
  echo "<td>{$rating['time']}</td>";
  echo "<td>{$rating['rating']}</td>";
  echo "<td>{$rating['user_name']}</td>";
  echo "<td>{$rating['review']}</td>";
  echo "<td>{$rating['one']}</td>";
  echo "</tr>";

}



-->

<body>
    <div id="heading">Rating and Reviews ...</div>
    <div id="review">
        <?php
        $totalr =0;
        $j=0;
        while ($rating = mysqli_fetch_assoc($ratings)) {
            $nm = $rating['user_name'];
            $rt  = $rating['ratedIndex'];
            $totalr+=$rt;
            $j++;
        ?>
            <div class='box blue'>
                <div class='top'>
                    <div class='name'><?php echo $nm; ?></div>
                    <div class='str'><?php for ($i = 1; $i <= $rt; $i++) { ?>
                            <span>⭐</span>
                        <?php } ?>
                    </div>
                </div>
                <div class='botto'>
                    <div class='revi'><?php echo $rating['rew']; ?></div>
                    <div class='time'><?php echo $rating['datet']; ?></div>
                </div>
            </div>
        <?php
        }
        $avgrt = $totalr/$j;
        echo "<span id='avgr'> Avrage Rating ====>>".$avgrt."</span> ";
        ?>
            


        <!-- <div class='box blue'>
            <div class='top'>
                <div class='name'>krishu9340</div>
                <div class='str'><?php //for ($i = 1; $i <= 5; $i++) { 
                                    ?>
                        <span></span>
                    <?php // } 
                    ?>
                </div>
            </div>
            <div class="botto">
                <div class='revi'>best game best game best game best game best game </div>
                <div class='time'>2023-11-23 12:25:02</div>
            </div>
        </div> -->




    </div>
</body>

</html>