<?php include('db_connect.php');
$user_id=$_GET['id'];
$sql="DELETE FROM user_tbl WHERE id=$user_id";

$query=$conn->query($sql);
if($query){
    header("Location:index.php");
}else{
    echo"failed to delete record";
}
 ?>
