<!doctype html>
<html lang="en">
  <head>
    <title>Pet Mart</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/index.css">  
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>


  <?php 
  
  include '../includes/header.php'; 
  
  
  $username = $_SESSION['username'];
  $contact = $_SESSION['contact'];
  $address = $_SESSION['address'];

    $query = "SELECT * FROM cart WHERE username = '$username' ";
    $result = mysqli_query($connection, $query);


  ?>

<br><br><br>

  <div class="container">

  <br><br>

      <h4 style="text-transform: uppercase;"><b>Cart</b></h4><br>

<!-- grid start  -->
    <div class="product-grid">


    <?php   

            $total = 0;

    
        if (isset($_POST['btn-submit'])) {


            $sel_query = "SELECT * FROM cart WHERE username = '$username' ";
            $sel_result = mysqli_query($connection, $sel_query);  

            while ($order_row = mysqli_fetch_assoc($sel_result)) {  

                $product = $order_row['product']; 
                $price = $order_row['price']; 
                

                $query = "INSERT INTO orders (product,status,username,contact,address) VALUES ('$product','ordered','$username','$contact','$address') ";
                $result = mysqli_query($connection, $query);                   
                
            
            }

            $del_query = "DELETE FROM cart WHERE username = '$username' ";
            $del_result = mysqli_query($connection, $del_query);  

            header("location:cart.php");

        }


    
        while ($row = mysqli_fetch_assoc($result)) {


        $price = $row['price'];

        $total = $total + $price;



    ?>

      <div class="card">
        <div class="card-body">
            <h5 class="card-title"><b><?php  echo $row['product']  ?></b></h5>
            <h5 class="card-title"><?php  echo 'Rs. '.$row['price'];  ?></h5>
            
            <a href="?demovecart=<?php echo $row['id'] ?>" class="btn btn-dark"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>

        </div>
      </div>

      <?php } ?>

    </div>

    <br>

    <h5 class="btn bg-info w-100 text-light"><b>TOTAL   : </b>  <?php  echo 'Rs. '.$total;  ?></h5>

    <form action="" method="post">

        <button type="submit" name="btn-submit" class="btn btn-success">Confirm</button>

    </form>


  </div>


    

    
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>