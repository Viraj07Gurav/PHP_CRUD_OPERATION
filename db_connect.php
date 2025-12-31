<?php 

$url="localhost";
$username="root";
$password="";
$db_name="crud_db";

$conn=mysqli_connect($url,$username,$password,$db_name);
if(! $conn){
    die("Connection Failed :".mysqli_connect_error());
}
?>