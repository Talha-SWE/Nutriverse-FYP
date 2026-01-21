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
include 'dashbord_includes/config.php';


?>


<?php 

$message ='';
$alert   ='';

if (isset($_GET['id'])) 
{
  $id =$_GET['id'];
  $sql ="DELETE FROM category_deatails WHERE cat_id = $id";
  $run =$con->query($sql);
  if($run) 
        {

            echo "<script> alert('delected successfully')</script>";
            
        }else
        {
            echo "<script> alert('Something Went wrong')</script>";
           
        }

}



 ?>

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>


    <div class="content-wrapper">
        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <div class="row">
              <!-- left column -->
              <div class="col-md-12">
                <div class="alert <?php echo $alert; ?>"></div>
              <h2>List Details</Datal></h2>
              <table class="table text-center table-responsive">
                <tr>
                  <th>Add Calories</th>
                  <th>Content Title</th>  
                  <th>Type</th>  
                  <th>Fats</th>  
                  <th>Cholesterol</th>  
                  <th>Sodium</th>  
                  <th>Potassium</th>  
                  <th>Carbohydrate</th>  
                  <th>Protein</th> 
               	  <th>Image</th>	
                  <th> Edite</th>
                  <th> Delete</th>
                </tr>
                  <?php 
                      $sql = "SELECT * FROM category_details";
                      $run = $con->query($sql);
                      while($fetch = $run->fetch_assoc()){
                  ?>
                 <tr>
                   <td><?php echo $fetch['add_calories']; ?></td>
                   <td><?php echo $fetch['content_title']; ?></td>
                   <td><?php echo $fetch['type']; ?></td>
                   <td><?php echo $fetch['fats']; ?></td>
                   <td><?php echo $fetch['cholesterol']; ?></td>
                   <td><?php echo $fetch['sodium']; ?></td>
                   <td><?php echo $fetch['potassium']; ?></td>
                   <td><?php echo $fetch['carbohydrate']; ?></td>
                   <td><?php echo $fetch['protein']; ?></td>
                   <td><img class="w-50 h-25" src="<?php echo $fetch['image']; ?>"></td>

                  <td>
                  	<a href="update_nutri.php?id=<?php echo $fetch['cat_id']; ?>">
	                    <button type="button" class="btn btn-success"
	                    data-toggle="modal" data-target="#" title="Edit">
	                    Edit</button>
                    </a>
                  </td>
                  <td>
                    <a href="?id=<?php echo $fetch['cat_id']; ?>">
                    <button type="button" class="btn btn-danger"
                    data-toggle="modal" data-target="#" title="Delect" value="">Delete
                      </button>
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </table>

          </div>
        </div>
      </div>
    </section>
</div>






<?php
include 'dashbord_includes/footer.php';
?>