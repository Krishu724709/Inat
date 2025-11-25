<?php
$id = $user_data['id'];
if (isset($_POST['selected_cur'])) {
    $sele = $_POST['selected_cur'];
    $query = "UPDATE `players` SET `curr` = $sele WHERE `players`.`id` = $id";
    mysqli_query($con, $query);
}
// $cur = $_POST['selected_cur'];
$cur = $user_data['curr'];;
if (!isset($_POST['selected_cur'])) {
    $cur_m = $cur;
} else {
    $cur_m = $sele;
}

switch ($cur_m) {
    case 0: {
            echo "
<style>
    * {
        cursor: url(cur_Cyellow_Bred.png) 3 5, auto;
    }
</style>";
            break;
        }
    case 1: {
            echo "
<style>
    * {
        cursor: url(cur_Cwhite_Bred.png) 3 5, auto;
    }
</style>";
            break;
        }
    case 2: {
            echo "
<style>
    * {
        cursor: url(cur_Caqua_Borange.png) 3 5, auto;
    }
</style>";
            break;
        }
    case 3: {
            echo "
<style>
    * {
        cursor: url(cur_Cblack_Bwhite.png) 3 5, auto;
    }
</style>";
            break;
        }
    case 4: {
            echo "
<style>
    * {
        cursor: url(cur_Cblack_Bred.png) 3 5, auto;
    }
</style>";
            break;
        }
}
// } else {
//     echo "
// <style>
//     * {
//         cursor: url(cur_Cblack_Bwhite.png) 3 5, auto;
//     }
// </style>";
// }
