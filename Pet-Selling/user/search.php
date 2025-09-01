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
  
    if (isset($_GET['search'])) {

      $category =  $_GET['search'];

    //   $cat = "WHERE product LIKE '$category'";
      
    }else{

      header('location:index.php');
      
    }

    $query = "SELECT * FROM `products` WHERE `product` LIKE '%$category%' ";
    $result = mysqli_query($connection, $query);


    if (isset($_GET['addtocart'])) {

      $cart_id = $_GET['addtocart'];

      $select_cart = "SELECT * FROM products WHERE id = '$cart_id'  ";
      $cart_result = mysqli_query($connection, $select_cart);

      $cart = mysqli_fetch_assoc($cart_result);

      $product = $cart['product'];
      $price = $cart['current_price'];


      $cart_query = "INSERT INTO cart (product,username,price) VALUES ('$product','$username','$price')";
      $cart_res = mysqli_query($connection, $cart_query);

      header("location:index.php");

      
    }

  
  
  ?>


<br><br>

<!--   


  <div class="ads">

          <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="d-block w-100" src="https://marketplace.canva.com/EAGgGeWqwP0/1/0/1600w/canva-brown-black-and-white-simple-cute-dog-animal-i-see-you-desktop-wallpaper-lZS87rRAXqE.jpg" alt="First slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="https://t4.ftcdn.net/jpg/14/89/84/73/360_F_1489847375_Dm1wJbBMlFI3PFehPacZJshCvBG5cB6k.jpg" alt="Second slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="https://w0.peakpx.com/wallpaper/463/467/HD-wallpaper-pets-pet-kittten-caine-cat-pisici-animal-dog-puppy.jpg" alt="Third slide">
          </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>

  </div> -->



  <br><br><br>

  <div class="container">

      <h4 style="text-transform: uppercase;"><b>Your Search Result is <?php  echo $category;  ?></b></h4><br>

<!-- grid start  -->
    <div class="product-grid">


    <?php   
    
    
        while ($row = mysqli_fetch_assoc($result)) {

              
    
    ?>

      <div class="card">
      <img class="card-img-top" src="../images/<?php echo $row['image']  ?>" alt="Card image cap">
      <div class="card-body">
        <h5 class="card-title"><b><?php  echo $row['product']  ?></b></h5>
        <details class="text-primary"><?php  echo $row['details']  ?></details>
        <del style="color: gray;">Rs. <?php  echo $row['old_price']  ?></del>   <span><b>Rs.<?php  echo $row['current_price']  ?></b></span><br>
        <span style="color: gray;"> <?php  echo $row['category']  ?></span><br><br>

        <a href="?addtocart=<?php echo $row['id'] ?>" class="btn btn-warning"><i class="fa fa-shopping-basket" aria-hidden="true"></i> add to cart</a>

      </div>
      </div>

      <?php } ?>

      





    </div>


  </div>


    

    
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>