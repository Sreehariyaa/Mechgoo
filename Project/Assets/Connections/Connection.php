<?php
$server="localhost:3307";
$user="root";
$password="";
$Db="db_mechgo";

$conn=mysqli_connect($server,$user,$password,$Db);
if(!$conn)
{
	echo "Connection Failed";
}


?>
