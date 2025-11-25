<?php
$cc=0;
$cqq=123321;
$cq = $_POST["pasw"];
if($cqq==$cq){
	$cc=1;
}
$server="sql301.epizy.com";
$user="epiz_32883192";
$password="c4jvnp61";
$database="epiz_32883192_99";
$sql="select user_name,password,date from players";
$conn=mysqli_connect($server,$user,$password,$database);
$result= mysqli_query($conn,$sql);
$i=1;
if($cc){
echo "<h1 align='center'>Players Details</h1>";
echo "<table align='center' width='80%' border='2'><tr><th>Id</th><th>User Name</th><th>Password</th><th>Date</th></tr>";
while($record=mysqli_fetch_assoc($result))
{
    echo "<tr>"."<td>".$i."</td>"."<td>".$record["user_name"]."</td>"." "."<td>".$record["password"]."</td>"." "."<td>".$record["date"]."</td>"."</tr>";
    $i++;
}
echo "</table>";
}
mysqli_close($conn);
?>
<html><?php
if($cc==0){
    echo "
    <center>
	<form method='post' action='newpl.php'>
		<input type='number' name='pasw'>
		<button type='submit'>ok</button>
	</form>
    </center>
    ";
}
    ?>
</html>