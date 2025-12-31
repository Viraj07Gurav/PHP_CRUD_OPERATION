<?php
include('db_connect.php');
$msg = "";
if(isset($_POST['submit'])){
    $id=$_POST['id'];
  $user=$_POST['name'];
  $gender=$_POST['gender'];
  $email=$_POST['email'];
  $mobile=$_POST['mobile'];
  if($user!='' && $gender !='' && $email !='' && $mobile !=''){
    $query="UPDATE user_tbl SET user='$user',gender='$gender',email='$email',mobile='$mobile' WHERE id='$id'";
    $result=$conn->query($query);
    if($result){
      header('Location:index.php');
    }else{
      $msg="record updatation failed";
    }
  }else{
$msg="filled the all fields";
}

}
?>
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
<?php include('Template/header.php'); ?>

<div class="container mt-4">

  <div class="mb-3">
      <a href="index.php" class="btn btn-primary">
        Go Back
      </a>
  </div>

  <form action="update.php" method="POST" class="card p-4 shadow-sm">

      <h4 class="mb-4 text-center">Update User</h4>

      <input type="hidden" name="id" value="<?php echo $id ?>">

      <div class="row mb-3">
          <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="name" class="form-control"
                     value="<?php echo $name ?>">
          </div>
      </div>

      <div class="row mb-3">
          <div class="col-md-6">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-control">
                  <option value="<?php echo $gender ?>">
                      <?php echo $gender ?>
                  </option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
              </select>
          </div>
      </div>

      <div class="row mb-3">
          <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control"
                     value="<?php echo $email ?>">
          </div>
      </div>

      <div class="row mb-4">
          <div class="col-md-6">
              <label class="form-label">Mobile</label>
              <input type="number" name="mobile" class="form-control"
                     value="<?php echo $mobile ?>">
          </div>
      </div>

      <?php if($msg != "") { ?>
      <div class="row mb-3">
          <div class="col-md-6">
              <div class="alert alert-warning">
                  <?php echo $msg; ?>
              </div>
          </div>
      </div>
      <?php } ?>

      <div class="row">
          <div class="col-md-6">
              <button type="submit" name="submit" class="btn btn-success w-100">
                Update
              </button>
          </div>
      </div>

  </form>

</div>

<?php include('Template/footer.php'); ?>


