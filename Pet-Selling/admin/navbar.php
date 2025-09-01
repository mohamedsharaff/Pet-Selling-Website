 <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav mr-auto mt-2 mt-lg-0">

            <li class="nav-item active">
                <a class="nav-link" href="products.php">Products</a>
            </li>

             <li class="nav-item active">
                <a class="nav-link" href="orders.php">Orders</a>
            </li>
            
        </ul>
        <form class="form-inline my-2 my-lg-0">
            <input class="form-control mr-sm-2" type="text" placeholder="Search">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>

        <form action="" method="post">

            <button type="submit" name="btn-logout" class="btn btn-danger" style="margin-left: 10px;">Logout</button>

        </form>

        
    </div>
  </nav>

  

  <?php

  include '../includes/main.php';

  if (isset($_POST['btn-logout'])) {

        $_SESSION['role'] = null;

  }
  
  if ($_SESSION['role'] !== 'admin' && $_SESSION['username'] !== null) {    

    header('location:../user/login.php');  

  }
  
  
  ?>