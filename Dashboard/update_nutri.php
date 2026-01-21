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
    $cat_id = $_GET['id'];
    $sql = "SELECT * FROM `category_details` WHERE cat_id = '$cat_id'";
    $run = $con->query($sql);
    $fetch = $run->fetch_assoc();
?>


<div class="content-wrapper">
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <h1 class="mt-5">Update Product</h1>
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
                <input type="hidden" id="inputName" name="content_id" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputName">Product Name</label>
                <input type="text" required id="inputName" name="content_title" class="form-control" value="<?php echo $fetch['content_title'];?>">
              </div>
              <div class="form-group">
                <label for="inputName">Product Type</label>
                <select name="type2" class="form-control" required>
                    <option selected value="<?php echo $fetch['type'] ?>"><?php echo $fetch['type'] ?></option>
                     <?php 

                        $sql2 = "SELECT * FROM categories";
                        $run2 = $con->query($sql2);
                        while($fetch2 = $run2->fetch_assoc()){
                      ?>
                      <option><?php echo $fetch2["category_name"]; ?> </option>
                    <?php } ?>    

                  </select>
              </div>
              <div class="form-group">
                <label for="inputName">Product Image</label>
                <input type="file" id="inputName" name="image" class="form-control" value="<?php echo $fetch['image'];?>">
                <img class="w-25 h-25 mt-3" src="<?php echo $fetch['image'];?>">
              </div>



            </div>
            <!-- /.card -->
          </div>

             <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Add Discriptions</h3>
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

               <div class="col-md-12 mt-4">
              </div>

              <div class="col-md-12">
                    <label for="inputStatus">Total Ingredients</label>
                    <textarea name="incri" cols="60" rows="5" class="form-control" placeholder="Incridients(Rice,Tomato,Chicken)"><?php echo $fetch['incridients'];?></textarea>
              </div>

              <!-- <div class="col-md-12 mt-4">
                    <label for="inputStatus">Add Recipe</label>
                    <textarea name="recipe" cols="60" rows="5" class="form-control" placeholder="Recipe Steps"><?php echo $fetch['recipe'];?></textarea>
              </div> -->

             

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
                    <input type="number" required id="inputName" name="fats" value="<?php echo $fetch['fats'];?>" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Cholesterol</label>
                    <input type="number" required id="inputName" name="cholesterol" value="<?php echo $fetch['cholesterol'];?>" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Sodium</label>
                    <input type="number" required id="inputName" name="sodium" value="<?php echo $fetch['sodium'];?>" class="form-control">
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-4">
                    <label for="inputStatus">Potassium</label>
                    <input type="number" required id="inputName" name="potassium" value="<?php echo $fetch['potassium'];?>" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Total Carbohydrate</label>
                    <input type="number" required id="inputName" name="carbohydrate" value="<?php echo $fetch['carbohydrate'];?>" class="form-control">
                  </div>
                  <div class="col-md-4">
                    <label for="inputStatus">Protein</label>
                    <input type="number" required id="inputName" name="protein" value="<?php echo $fetch['protein'];?>" class="form-control">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <div class="row col-md-12">
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <input type="submit" name="update_btn" class="btn btn-primary col-md-6" value="Add Nutrition">
                  </div>
                  <div class="col-md-4"></div>

                </div>
              </div>


        </form>

<?php

if (isset($_POST['update_btn'])) {

  
  $content_title = $_POST['content_title'];
  $content_type = $_POST['type2'];
  $fileimg = $_FILES['image']['name'];
  $tmpname = $_FILES['image']['tmp_name'];
  $image = "images/" . $fileimg;
  move_uploaded_file($tmpname, $image);
  // $introduction = $_POST['intro'];
  $incridients = $_POST['incri'];
  // $recipe = $_POST['recipe'];
  $fats = $_POST['fats']*9;
  $cholesterol = $_POST['cholesterol'];
  $sodium = $_POST['sodium'];
  $carbohydrate = $_POST['carbohydrate']*4;
  $potassium = $_POST['potassium'];
  $protein = $_POST['protein']*4;
  $total_calories = $fats + $carbohydrate + $protein;


  

  if ($fileimg!='') {

        $sql = "UPDATE category_details SET add_calories ='$total_calories', content_title = '$content_title',`type`='$content_type', incridients = '$incridients', fats= '$fats', cholesterol = '$cholesterol', sodium = '$sodium', potassium = '$potassium', carbohydrate = '$carbohydrate', protein = '$protein', image = '$image' WHERE cat_id = '$cat_id'";
          $run = $con->query($sql);

           echo "<script> alert('Content Add successfully')</script>";
        ?>
        <script>
           window.location="list_celerio.php";
        </script>
        <?php

  } else {

      $sql = "UPDATE category_details SET  add_calories ='$total_calories', content_title = '$content_title',`type`='$content_type', incridients = '$incridients', fats= '$fats', cholesterol = '$cholesterol', sodium = '$sodium', potassium = '$potassium', carbohydrate = '$carbohydrate', protein = '$protein' WHERE cat_id = '$cat_id'";
          $run = $con->query($sql);

        // echo "<script> alert('Content Add successfully')</script>";
        echo $sql;
        ?>
        <script>
          //  window.location="list_celerio.php";
        </script>
        <?php
  }
}


?>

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