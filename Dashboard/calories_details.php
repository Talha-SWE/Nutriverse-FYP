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

if (isset($_POST['sub_btn'])) {

  $content_title = $_POST['content_title'];
  $content_type = $_POST['type'];
  $fileimg = $_FILES['image']['name'];
  $tmpname = $_FILES['image']['tmp_name'];
  $img_name_folder = "images/" . $fileimg;
  move_uploaded_file($tmpname, $img_name_folder);
   $incri2 = $_POST['incri'];
   $incri = str_replace("'", "\'", $incri2);
  $fats = $_POST['fats']*9;
  $cholesterol = $_POST['cholesterol'];
  $sodium = $_POST['sodium'];
  $potassium = $_POST['potassium'];
  $carbohydrate = $_POST['carbohydrate']*4;
  $protein = $_POST['protein']*4;
  $total_calories = $fats + $carbohydrate + $protein;

  

  $sql = "INSERT INTO `category_details`(`add_calories`, `content_title`, `incridients`, `type`, `fats`, `cholesterol`, `sodium`, `potassium`, `carbohydrate`, `protein`, `image`) VALUES ('$total_calories','$content_title','$incri','$content_type','$fats','$cholesterol','$sodium','$potassium','$carbohydrate','$protein','$img_name_folder')";
  $run = $con->query($sql);

  if ($run=true) {
    echo "<script> alert('Content Add successfully')</script>";
    ?>
        <script>
          window.location='calories_details.php';
        </script>
    <?php
  } else {
    echo "<script> alert('Something Went wrong')</script>";
  }
}


?>



<div class="content-wrapper">
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <h1 class="mt-5">Add Product</h1>
        <form method="POST" action="" enctype="multipart/form-data">
          <div class="alert <?php echo $alert; ?>"></div>

          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Select Calories & Product Name</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">

            
              <div class="form-group">
                <label for="inputName">Product Name</label>
                <input type="text" required id="inputName" name="content_title" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputName">Product Type</label>
                <select name="type" class="form-control" required>
                    <option selected disabled>Select one</option>
                     <?php 
                        $sql = "SELECT * FROM categories";
                        $run = $con->query($sql);
                        while($fetch = $run->fetch_assoc()){
                      ?>
                      <option><?php echo $fetch["category_name"]; ?> </option>
                    <?php } ?>    

                  </select>
              </div>
              <div class="form-group">
                <label for="inputName">Product Image</label>
                <input type="file" required id="inputName" name="image" class="form-control">
              </div>



            </div>
            <!-- /.card -->
          </div>

             <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Add Descriptions</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">

              <div class="form-group">
                <input type="hidden" id="inputName" name="content_id" class="form-control">
              </div>

              <div class="col-md-12">
                    <label for="inputStatus">Total Ingredients</label>
                    <textarea name="incri" cols="60" rows="5" class="form-control" placeholder="Ingredients(Rice,Tomato,Chicken)"></textarea>
              </div>

              </div></div>
            <!-- /.card -->


          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Nutrition Facts in (grams)</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <input type="hidden" id="inputName" name="content_id" class="form-control">
              </div>

              <div class="form-group">
                <div class="row">
                  <div class="col-md-4">
                    <label for="inputStatus">Total Fat</label>
                    <input type="number" required id="inputName" name="fats" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Cholesterol</label>
                    <input type="number" required id="inputName" name="cholesterol" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Sodium</label>
                    <input type="number" required id="inputName" name="sodium" class="form-control">
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-4">
                    <label for="inputStatus">Potassium</label>
                    <input type="number" required id="inputName" name="potassium" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Total Carbohydrate</label>
                    <input type="number" required id="inputName" name="carbohydrate" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Protein</label>
                    <input type="number" required id="inputName" name="protein" class="form-control">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <div class="row col-md-12">
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <input type="submit" name="sub_btn" class="btn btn-primary col-md-6" value="Add Nutrition">
                  </div>
                  <div class="col-md-4"></div>

                </div>
              </div>

        </form>
      </div>
      <!-- /.card -->
    </div>



</div>
</section>
</div>
<!-- /.content -->
<?php
include 'dashbord_includes/footer.php';

?>