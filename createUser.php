<?php
include('db_connect.php');
$msg = "";
if(isset($_POST['submit'])){

  $user=$_POST['name'];
  $gender=$_POST['gender'];
  $email=$_POST['email'];
  $mobile=$_POST['mobile'];
  if($user!='' && $gender !='' && $email !='' && $mobile !=''){
    $query="INSERT INTO user_tbl(user,gender,email,mobile) VALUES('$user','$gender','$email','$mobile')";
    $result=$conn->query($query);
    if($result){
      $msg="record inserted";
    }else{
      $msg="insertion failed";
    }
  }else{
$msg="filled the all fields";
}

}
?>

<?php 
include('Template/header.php');

?>

<div class="container">

<form method="POST" action="createUser.php">
   <div class="row">
  <div class="form-group">
    <div >
    <?php if(isset($_POST['submit'])){?>
      <div class="alert alert-dismissible alert-warning">
        <?php echo $msg;?>
      </div>
<?php
    }
    ?>
    </div>
  </div>
 </div>
  <div class="mb-3">
     <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div  >
      <label for="" class="control-label">Gender</label>
      <select name="gender" class="form-control" id="">
        <option value="">Select</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
    </div>
    



    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Mobile</label>
    <input type="number" name="mobile" class="form-control" id="exampleInputPassword1">
  </div>
 
 <div class="row">
  <div class="form-group">
    <div class="col-md-6">
      <input type="submit" class="btn btn-primary" name="submit">
    </div>
  </div>
 </div>
</form>
</div>
<?php include('Template/footer.php') ?>
