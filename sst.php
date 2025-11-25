<?php
$cc=0;
$cqq=1221;
$cq = $_POST["pasw"];
if($cqq==$cq){
	$cc=1;
}
$rt=0;
$server="sql301.epizy.com";
$user="epiz_32883192";
$password="c4jvnp61";
$database="epiz_32883192_99";
$sql="select ratedIndex,datet,rew,user_name from stars ORDER BY `stars`.`datet` DESC";
$conn=mysqli_connect($server,$user,$password,$database);
$result= mysqli_query($conn,$sql);
$i=1;
if($cc){
echo "<h1 align='center'>Players Details</h1>";
echo "<table align='center' width='80%' border='2'><tr><th>Id</th><th>rate</th><th>time</th><th>rew</th><th>name</th></tr>";
while($record=mysqli_fetch_assoc($result))
{
    echo "<tr>"."<td>".$i."</td>"."<td>".$record["ratedIndex"]."</td>"." "."<td>".$record["datet"]."</td>"." "."<td>".$record["rew"]."</td>"." "."<td>".$record["user_name"]."</td>"."</tr>";
    $i++;
    $rt+=$record["ratedIndex"];
}
echo "</table>";
$av_rt = number_format($rt/$i,1);
echo $av_rt;
}
mysqli_close($conn);
?>
<html><?php
if($cc==0){
    echo "
    <center>
	<form method='post' action='sst.php'>
		<input type='number' name='pasw'>
		<button type='submit'>ok</button>
	</form>
    </center>
    ";
}
    ?>
</html>