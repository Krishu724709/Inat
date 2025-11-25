
<?php
include("check_login.php");
?>
<?php
include "up_rating.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <?php include("set_cur.php"); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Congratulations</title>
    <link rel="stylesheet" href="cong.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <style>
        .fa-star.active {
            color: red;
        }
    </style>
</head>

<body>
    <audio id="mu" controls loop src="music/cong.mp3"></audio>
    <audio id="sel" controls hidden src="music/sel.mp3"></audio>
    <audio id="sel" controls hidden src="music/str.mp3"></audio>
    <div id="pl" onclick="pu()">
        <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 640 512">
            <path d="M533.6 32.5C598.5 85.3 640 165.8 640 256s-41.5 170.8-106.4 223.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C557.5 398.2 592 331.2 592 256s-34.5-142.2-88.7-186.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM473.1 107c43.2 35.2 70.9 88.9 70.9 149s-27.7 113.8-70.9 149c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C475.3 341.3 496 301.1 496 256s-20.7-85.3-53.2-111.8c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zm-60.5 74.5C434.1 199.1 448 225.9 448 256s-13.9 56.9-35.4 74.5c-10.3 8.4-25.4 6.8-33.8-3.5s-6.8-25.4 3.5-33.8C393.1 284.4 400 271 400 256s-6.9-28.4-17.7-37.3c-10.3-8.4-11.8-23.5-3.5-33.8s23.5-11.8 33.8-3.5zM301.1 34.8C312.6 40 320 51.4 320 64V448c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352H64c-35.3 0-64-28.7-64-64V224c0-35.3 28.7-64 64-64h67.8L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3z" />
        </svg>
    </div>
    <div id="pu" onclick="pla()">
        <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 576 512">
            <path d="M301.1 34.8C312.6 40 320 51.4 320 64V448c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352H64c-35.3 0-64-28.7-64-64V224c0-35.3 28.7-64 64-64h67.8L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3zM425 167l55 55 55-55c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-55 55 55 55c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-55-55-55 55c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l55-55-55-55c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0z" />
        </svg>
    </div>
    <div id="r"></div>
    <h1>Congratulations<br>to You</h1>
    <canvas id="birthday"></canvas>
    <div class="star-rating">
        <div>
            <?php for ($i = 0; $i < 5; $i++) { ?>
                <i class="fa fa-star fa-2x <?php if ($i < round($avg)) echo 'active'; ?>" data-index="<?php echo $i; ?>"></i>
            <?php } ?>
            <br><br>
            <?php //echo round($avg, 2); 
            ?>
        </div>
        <form action="" method="post">
            <input id="rra" hidden name="rating" type="number">
            <div id="rating_btn"><button type="submit">Rate Your Jurney</button></div>
            <textarea id="rew" placeholder="Write Your Review Here..." name="review" rows="4"></textarea>
        </form>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script>
            var ratedIndex = -1,
                uID = 0;
            srat();
            $(document).ready(function() {
                resetStarColors();

                // if (localStorage.getItem('ratedIndex') != null) {
                //     setStars(parseInt(localStorage.getItem('ratedIndex')));
                //     uID = localStorage.getItem('uID');
                // }

                $('.fa-star').on('click', function() {
                    ratedIndex = parseInt($(this).data('index'));
                    localStorage.setItem('ratedIndex', ratedIndex);
                    saveToTheDB();
                    srat();
                });

                $('.fa-star').mouseover(function() {
                    resetStarColors();
                    var currentIndex = parseInt($(this).data('index'));
                    setStars(currentIndex);
                    document.getElementById('sel').play();
                });

                $('.fa-star').mouseleave(function() {
                    resetStarColors();

                    if (ratedIndex != -1)
                        setStars(ratedIndex);
                });
            });

            function saveToTheDB() {
                $.ajax({
                    url: "index.php",
                    method: "POST",
                    dataType: 'json',
                    data: {
                        save: 34,
                        uID: uID,
                        ratedIndex: ratedIndex
                    },
                    // success: function(r) {
                    //     uID = r.id;
                    //     localStorage.setItem('uID', uID);
                    // }
                });
            }

            function setStars(max) {
                for (var i = 0; i <= max; i++)
                    $('.fa-star[data-index=' + i + ']').addClass('active');
            }

            function resetStarColors() {
                $('.fa-star').removeClass('active');
            }

            function srat() {
                document.getElementById('rra').value = ratedIndex + 1;
            }
        </script>
    </div>

    <!-- JavaScript to capture user clicks and send ratings to the server -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".star").click(function() {
                var rating = $(this).data("rating");
                // Send rating to the server using AJAX
                $.ajax({
                    type: "POST",
                    url: "save_rating.php",
                    data: {
                        rating: rating
                    },
                    success: function(response) {
                        // Handle the response (e.g., update average rating)
                    },
                });
            });
        });
    </script>
</body>
<script src="cong.js"></script>

</html>