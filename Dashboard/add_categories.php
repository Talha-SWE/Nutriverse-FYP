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



<?php


$message = '';
$alert = '';
    
    if (isset($_POST['addcotegry'])) 
    {
        
        $calorie_name    = $_POST['calorie_name'];
        $fileimg = $_FILES['category_image']['name'];
        $tmpname = $_FILES['category_image']['tmp_name'];
        $cat_img = "images/" . $fileimg;
        move_uploaded_file($tmpname, $cat_img);
    
        $sql ="INSERT INTO categories (`category_name`, `category_image`) VALUES ('$calorie_name','$cat_img')";
        $run = $con->query($sql);

        if($run) 
            {

              echo "<script> alert('category Add successfully')</script>";
                ?>
                  <script>
                    window.location='add_categories.php';
                  </script>
                <?php
                
            }else
            {
                echo "<script> alert('Something Went wrong')</script>";
               
            }

    }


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
                <h3 class="card-title">ADD TYPES</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">TYPES</label>
                        <input type="text" name="calorie_name" required class="form-control" id="exampleInputEmail1" placeholder="Enter Celery Name">
                      </div>
                    </div> 
                  </div>
                   <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">TYPES IMAGE</label>
                        <input type="file" name="category_image" required class="form-control" id="exampleInputEmail1" placeholder="Enter Calories Number">
                      </div>
                    </div> 
                  </div>

                </div>
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="addcotegry" value="Add Celery ">             
                </div>
              </form>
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