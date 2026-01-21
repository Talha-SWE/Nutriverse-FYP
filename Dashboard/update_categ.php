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
    $id = $_GET['id'];
    $sql = "SELECT * FROM `categories` WHERE sno = '$id'";
    $run = $con->query($sql);
    $fetch = $run->fetch_assoc();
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
                <h3 class="card-title">UPDATE TYPES</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">TYPES</label>
                        <input type="text" name="category_name" class="form-control" id="exampleInputEmail1" placeholder="Enter Celery Name" value="<?php echo $fetch['category_name']; ?>">
                      </div>
                    </div> 
                  </div>
                   <div class="col-md-6">     
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">TYPES IMAGE</label>
                        <input type="file" name="category_image" class="form-control" id="exampleInputEmail1" placeholder="Enter Calories Number" value="<?php echo $fetch['category_image']; ?>">
                        <img class="w-25" src="<?php echo $fetch['category_image']; ?>">
                      </div>
                    </div> 
                  </div>

                </div>
                <div class="card-footer">
                  <input type="submit" class="btn btn-primary" name="updatecotegry" value="Submite ">             
                </div>
              </form>



<?php


$message = '';
$alert = '';
    
    if (isset($_POST['updatecotegry'])) 
    {
        $category_name    = $_POST['category_name'];
        $fileimg = $_FILES['category_image']['name'];
        $tmpname = $_FILES['category_image']['tmp_name'];
        $category_image = "images/" . $fileimg;
        move_uploaded_file($tmpname, $category_image);
    

        if($fileimg!='') 
            {
                  
              $sql ="UPDATE categories SET category_name = '$category_name', category_image = '$category_image' WHERE sno = '$id'";
              $run = $con->query($sql);

                echo "<script> alert('category Add successfully')</script>";
               ?>
                <script>
                   window.location="list_type.php";
                </script>
                <?php
            }else
            {
              $sql ="UPDATE categories SET category_name = '$category_name' WHERE sno = '$id'";
              $run = $con->query($sql);

                echo "<script> alert('category Add successfully')</script>";
                 ?>
                <script>
                   window.location="list_type.php";
                </script>
                <?php
               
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