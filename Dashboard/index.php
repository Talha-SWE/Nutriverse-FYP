<?php
  session_start();
 include 'dashbord_includes/header.php';?>

<style>
  .button
  {
    margin-top: -65px;
  }
 
</style>



<body class="hold-transition login-page">
<center>

  <div class="login-box mt-5">
    <div class="login-logo">
      <a href="#"><b><img src="images/logo.png" style="width: 150px; padding: 20px;"></b></a>
    </div>
    <!-- /.login-logo -->

  <div class="col-md-12">
    <div class="card">
      <div class="card-body login-card-body">

        <form  method="POST" action="" enctype="multipart/form-data">

          <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>

          <div class="input-group mb-3">
            <input type="password" name="pass" class="form-control" placeholder="Password">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-4">
              <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
          </div>

        </form>

        <?php
          

        if (isset($_POST['submit'])) {

            $email = $_POST['email'];
            $pass = $_POST['pass'];

            $qry = "SELECT * FROM `admin` WHERE `email` ='$email' AND `pass` ='$pass'";

            $run = mysqli_query($con, $qry);
            $data = mysqli_fetch_assoc($run);

            
            if (!empty($data)) {
              header('location:dashboard.php');
              $_SESSION['email'] = $email;
            }            
            else{
              ?>
              <br>
              <div class="data text-danger table-danger text-center">Data Not Found !</div>
              <?php
            }

           }


          ?>





      </div>
      <!-- /.login-card-body -->
    </div>  
  </div>

</center>
</body>
 

