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
  $sql ="DELETE FROM categories WHERE sno = $id";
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
              <table class="table text-center table-responsive-lg">
                <tr>
                  <th>Types Name</th>
                  <th>Types Image</th>  
                  <th> Edit</th>
                  <th> Delete</th>
                </tr>
                  <?php 
                      $sql = "SELECT * FROM categories";
                      $run = $con->query($sql);
                      while($fetch = $run->fetch_assoc()){
                  ?>
                 <tr>
                   <td><strong><?php echo $fetch['category_name']; ?></strong></td>
                   <td><img style="width: 150px; height:100px;" src="<?php echo $fetch['category_image']; ?>"></td>

                  <td>
                  	<a href="update_categ.php?id=<?php echo $fetch['sno']; ?>">
	                    <button type="button" class="btn btn-success"
	                    data-toggle="modal" data-target="#" title="Edit">
	                    Edit</button>
                    </a>
                  </td>
                  <td>
                    <a href="?id=<?php echo $fetch['sno']; ?>">
                    <button type="button" class="btn btn-danger"
                    data-toggle="modal" data-target="#" title="Delete" value="">Delete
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