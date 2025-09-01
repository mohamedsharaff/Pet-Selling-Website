<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

  <?php 
  
  include '../includes/header.php';

  $username = $_SESSION['username'];

  $query = "SELECT * FROM orders WHERE username = '$username' ORDER BY date DESC ";
  $result = mysqli_query($connection, $query);

  if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $del = "UPDATE orders SET status = 'cancelled' WHERE id = '$id'  ";
    $dlt = mysqli_query($connection, $del);

    header("location:my-orders.php");
    
  }

  
  
  ?>


<br><br><br><br>



    <div class="container">

    <h2 class="text-primary"><b>MY ORDERS</b></h2><br>

        <table class="table table-striped table-inverse">
        <thead class="thead-inverse">
            <tr>
                <th>ID</th>
                <th>PRODUCT</th>
                <th>DATE</th>
                <th>STATUS</th>
                <th>ACTION</th>
               
            </tr>
            </thead>

            <tbody>

            <?php

              while ($row = mysqli_fetch_assoc($result)) {
            
            ?>
                <tr>
                    
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['product'] ?></td>
                    <td><?php echo $row['date'] ?></td>
                    <td><?php echo $row['status'] ?></td>
                  
                    <td>

                    <a href="?delete=<?php echo $row['id'] ?>" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"> Cancel</i></a>

                    </td>
                    
                </tr>

                <?php } ?>
               
            </tbody>
    </table>

    </div>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>