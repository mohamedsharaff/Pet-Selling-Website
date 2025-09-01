<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="css/signup.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>


  
  <?php

  

  include '../includes/main.php';
  
        if (isset($_POST['btn-signup'])) {

            $username = $_POST['username'];
            $contact = $_POST['contact'];
            $address = $_POST['address'];
            $password = $_POST['password'];

            $sel = "SELECT * FROM users WHERE username = '$username'";
            $select = mysqli_query($connection , $sel);

            $row = mysqli_fetch_assoc($select);

            if ($row > 0) {
                
                echo "
                
                <div class='alert alert-danger' role='alert'>

                    <strong>Duplicate Username</strong>

                </div>
                ";

            }else {
                
            $ins = "INSERT INTO users (username, contact, address, password, role) VALUES ('$username','$contact','$address','$password','user')";
            $res = mysqli_query($connection , $ins);

            
            echo "
            
                <div class='alert alert-primary' role='alert'>

                    <strong>Your account sucessfully created</strong> <a href='login.php'>      Login now ...</a>

                </div>
            
            
                ";

            }
           
        }
  
  ?>
    
    <div class="card card0 border-0">
        <div class="row d-flex">
            <div class="col-lg-6">
                <div class="card1 pb-5"><br><br><br><br><br><br><br><br><br>
                    <!-- <div class="row">
                        <img src="../images/logo.jpeg" class="logo">
                        
                    </div> -->
                    <div class="row px-3 justify-content-center mt-4 mb-5 border-line">
                        <img src="../images/logo.jpeg" class="image">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">

            <br><br>

              <h3><center>Create Account</center></h3><br><br>

                <div class="card2 card border-0 px-4 py-5">

                    <form action="" method="post">

                        <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Username</h6></label>
                        <input class="mb-4" type="text" name="username" placeholder="username" required>
                    </div>

                    <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Contact No</h6></label>
                        <input class="mb-4" type="tel" name="contact" placeholder="contact no" required>
                    </div>

                    <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Address</h6></label>
                        <input class="mb-4" type="text" name="address" placeholder="Address" required>
                    </div>

                    <div class="row px-3">
                        <label class="mb-1"><h6 class="mb-0 text-sm">Password</h6></label>
                        <input class="mb-4" type="text" name="password" placeholder="Password" required>
                    </div>

                   
                   
                    <button type="submit" class="btn btn-info" name="btn-signup">Sign Up</button>
                    <a href="login.php" class="btn btn-primary">Login</a>

                    </form>

                </div>
            </div>
        </div>


        
        <div class="bg-blue py-4" style="margin-top: 100px;">
            <div class="row px-3">
                <small class="ml-4 ml-sm-5 mb-2">Copyright &copy; PAWFECT PETS South Eastern University of Sri Lanka</small>
                <div class="social-contact ml-4 ml-sm-auto">
                    <span class="fa fa-facebook mr-4 text-sm"></span>
                    <span class="fa fa-google-plus mr-4 text-sm"></span>
                    <span class="fa fa-linkedin mr-4 text-sm"></span>
                    <span class="fa fa-twitter mr-4 mr-sm-5 text-sm"></span>
                </div>
            </div>
        </div>
    </div>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>