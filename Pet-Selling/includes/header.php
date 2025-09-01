<nav class="navbar navbar-expand-lg navbar-dark bg-primary" style="position: fixed; width: 100%; z-index:10000;">

<img src="../images/logo.jpeg" alt="" width="50px" style="margin-right: 20px;">


<a class="navbar-brand" href="index.php"><b>PAWFECT PETS</b> </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link active" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>

     <li class="nav-item dropdown active">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Pets
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="index.php?category=cat">Cat</a>
          <a class="dropdown-item" href="index.php?category=dog">Dog</a>
          <a class="dropdown-item" href="index.php?category=parrot">Parrot</a>
          <a class="dropdown-item" href="index.php?category=rabit">Rabit</a>
          <a class="dropdown-item" href="index.php?category=fish">Fish</a>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link active" href="index.php?category=foods">Foods</a>
      </li>

      <li class="nav-item">
        <a class="nav-link active" href="index.php?category=medicine">Medicines</a>
      </li>

      <li class="nav-item">
        <a class="nav-link active" href="cart.php">Cart</a>
      </li>

      <li class="nav-item">
        <a class="nav-link active" href="my-orders.php">Orders</a>
      </li>
     
    </ul>

    <?php 
    
      if (isset($_POST['btn-search'])) {
        
        $isearch = $_POST['search'];

        header("location:../user/search.php?search=$isearch");

      }
    

    ?>


    <form class="form-inline my-2 my-lg-0" method="post" action="">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search" name="search"> 
      <button class="btn btn-outline-light my-2 my-sm-0" type="submit" name="btn-search">Search</button>
      
    </form>

    <form action="" method="post">

      <button class="btn btn-danger" type="submit" name="btn-logout" style="margin-left: 10px;">Logout</button>

    </form>
  </div>
</nav>

<?php


  include '../includes/main.php';

  if (isset($_POST['btn-logout'])) {

    $_SESSION['username'] = null;
    $_SESSION['contact'] = null;
    $_SESSION['address'] = null;
    
  }

    if ($_SESSION['username'] == null) {

      header("location:login.php");

    }


?>