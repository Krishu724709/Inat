<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "epiz_32883192_99";

if (!$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)) {

	die("failed to connect!");
}