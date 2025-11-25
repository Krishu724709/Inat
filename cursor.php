<?php
if (isset($_GET['cursor'])) {
    if ($_GET['cursor'] == 1) {
        echo "
<style>

    * {
        cursor: url(cur_Cwhite_Bred.png) 3 5, auto;
    }
</style>
";
    } else if ($_GET['cursor'] == 2) {
        echo "
<style>

    * {
        cursor: url(cur_Cblack_Bwhite.png) 3 5, auto;
    }
</style>
";
    } else if ($_GET['cursor'] == 3) {
        echo "
<style>

    * {
        cursor: url(cur_Cblack_Bred.png) 3 5, auto;
    }
</style>
";
    } else if ($_GET['cursor'] == 4) {
        echo "
<style>
    * {
        cursor: url(cur_Caqua_Borange.png) 3 5, auto;
    }
</style>
";
    } else if ($_GET['cursor'] == 5) {
        echo "
<style>
    * {
        cursor: url(cur_Cyellow_Bred.png) 3 5, auto;
    }
</style>
";
    }
} else {
    echo "
    <style>
        * {
            cursor: url(cur_Cblack_Bwhite.png) 3 5, auto;
        }
    </style>
    ";
}

// else {
//     echo "
// <style>
//     * {
//         cursor: url(cur_Cyellow_Bred.png) 3 5, auto;
//     }
// </style>
// ";
// }
