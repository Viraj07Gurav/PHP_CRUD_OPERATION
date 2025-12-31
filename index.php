<?php include('Template/header.php') ?>
<div class="container">
    <a href="createUser.php" class="btn btn-outline-primary btn-lg"><i class="fa-solid fa-plus"></i>ADD USER</a>
    <form action="index.php" method="POST">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
      <th scope="col">NAME</th>
      <th scope="col">GENDER</th>
      <th scope="col">EMAIL</th>
      <th scope="col">MOBILE</th>
      <th scope="col">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include('db_connect.php');
                    $query="SELECT * FROM user_tbl";
                    $result=mysqli_query($conn,$query) or die('error');
                    if(mysqli_num_rows($result)>0){
                        while($row=mysqli_fetch_assoc($result)){
                            $id=$row['id'];
                            $user=$row['user'];
                            $gender=$row['gender'];
                            $email=$row['email'];
                            $mobile=$row['mobile'];
                            ?>
                            <tr>
                                <th scope="row" ><?php echo $id;?></th>
                                <td><?php echo $user; ?></td>
                                <td><?php echo $gender;?></td>
                                <td><?php echo $email;?></td>
                                <td><?php echo $mobile;?></td>
                                <td>
                                    <a href="read.php?id=<?php echo $id;?>" class="btn btn-primary" >
                                        VIEW
                                    </a>

                                     <a href="update.php?id=<?php echo $id;?>" class="btn btn-success" >
                                        UPDATE
                                    </a>
                                     <a href="delete.php?id=<?php echo $id;?>" class="btn btn-danger" >
                                        DELETE
                                    </a>
                                </td>
                       </tr>
                       <?php     
                        }
                    }else{?>
                    <tr>
                        <td>No record found</td>
                    </tr>

                       <?php 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </form>
</div>
<?php include('Template/footer.php') ?>