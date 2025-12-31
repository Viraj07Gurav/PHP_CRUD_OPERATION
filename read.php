<?php
$id=$_GET['id'];
include('db_connect.php');
$query="SELECT * FROM user_tbl WHERE id=$id";
$result=mysqli_query($conn,$query) or die('error');
if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
        $id=$row['id'];
        $name=$row['user'];
        $gender=$row['gender'];
        $email=$row['email'];
        $mobile=$row['mobile'];
    }
}else{
    echo 'no record found';
}
?>
<?php include('Template/header.php') ?>
<a href="index.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-house"></i> BACK TO HOME</a>
<div><h4 style="color:blue">View user Details</h4></div>
<div class="table-responsive">
    <table class="table table-hover">
        <tr>
            <th>Username</th>
            <td><?php echo $name ?></td>

        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo $gender ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo $email ?></td>
        </tr>
        <tr>
            <th>Mobile</th>
            <td><?php echo $mobile ?></td>
        </tr>
    </table>
</div>
<?php include('Template/footer.php')?>