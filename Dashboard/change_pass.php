<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location:index.php');
}
?>
<?php 
include 'dashbord_includes/header.php';
include 'dashbord_includes/topbar.php';
include 'dashbord_includes/sidebar.php';
?>


<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
             <div class="alert <?php echo $alert; ?>"></div>
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">CHANGE PASSWORD</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" method="POST" action="" enctype="multipart/form-data">
                <div class="row">

                  <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">EMAIL</label>
                        <input type="email" name="email" class="form-control" id="exampleInputEmail1" placeholder="Enter Your Email">
                      </div>
                    </div> 
                  </div>
                   
                   <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">PASSWORD</label>
                        <input type="password" name="pass" class="form-control" placeholder="Enter Your Password">
                      </div>
                    </div> 
                  </div>

                </div>
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="changepass" value="Submit">             
                </div>
              </form>



<?php


$message = '';
$alert = '';
    
    if (isset($_POST['changepass'])) 
    {
        $email    = $_POST['email'];
        $pass    = $_POST['pass'];
       
  
        $sql ="UPDATE admin SET email = '$email', pass = '$pass'";
        $run = $con->query($sql);

        if($run) 
            {
           
                echo "<script> alert('Change Password successfully')</script>";
               
            }else
            {
              echo "<script> alert('Went Something Wrong')</script>"; 
            }

    }


 ?>


            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>



<?php  
include 'dashbord_includes/footer.php';
?>