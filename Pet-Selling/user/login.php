<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

  <?php

  include '../includes/main.php';

  //empty variable 

    $wrong_input = '';


    $_SESSION['username'] = null;
    $_SESSION['contact'] = null;
    $_SESSION['address'] = null;
    $_SESSION['role'] = null;


    
  if (isset($_POST['login'])) {

    $username = $_POST['iusername'];
    $password = $_POST['ipassword'];

    
    //admin 
    $admin_query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' ";
    $admin_result = mysqli_query($connection,$admin_query);

    $row_admin = mysqli_fetch_assoc($admin_result);

      if ($row_admin  > 0 && $row_admin['role'] == 'admin') {

        $_SESSION['username'] = $_POST['iusername'];
        $_SESSION['contact'] = $row_admin['contact'];
        $_SESSION['address'] = $row_admin['address'];
        $_SESSION['role'] = $row_admin['role'];


        header('location:../admin/products.php');    

      }else if ($row_admin > 0 && $row_admin['role'] == 'user' ){
        
        $_SESSION['username'] = $_POST['iusername'];
        $_SESSION['contact'] = $row_admin['contact'];
        $_SESSION['address'] = $row_admin['address'];

        header('location:index.php');    


      }else{

        $wrong_input = 'is-invalid';

      }

    
   
    // header('location:direction.php');

  }


  
  
  ?>



  <div class="login-container">


    <center><h3><b>LOGIN</b></h3></center><br><br>

    <form action="" method="post">

        <span>USERNAME</span><br>
        <input type="text" name="iusername" class="form-control <?php echo $wrong_input; ?>" >
        <div class="invalid-feedback">invalid username</div><br>

        <span>PASSWORD</span><br>
        <input type="password" name="ipassword" class="form-control <?php echo $wrong_input; ?>">
        <div class="invalid-feedback">invalid password</div><br>


        <button type="submit" name="login" class="btn btn-dark" style="width: 100%;">Submit</button><br><br>

        <a href="signup.php" class="text-light">Create a new account</a>


    </form>

  </div>

    
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>