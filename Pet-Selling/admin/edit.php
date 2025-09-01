<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

 

  <?php

  include 'navbar.php';

  
  $id = $_GET['edit'];

  
        if(isset($_POST["btn-edit"])) {

            
  
            if (empty($_FILES['photo']['name'])) {

                echo    "

                <div class='alert alert-danger' role='alert'>   please upload a image   </div>

                ";               

            
            }else {

                $target_dir = "../images/";

                $target_file_name  = $target_dir .time(). $_FILES["photo"]["name"];
                
                $temp_name = $_FILES["photo"]["tmp_name"];

                move_uploaded_file($temp_name, $target_file_name);


                $product = $_POST['product'];
                $details = $_POST['details'];
                $old_price = $_POST['old_price'];
                $new_price = $_POST['new_price'];
                $category = $_POST['category'];

                $query = "UPDATE products SET product='$product',details='$details',image='$target_file_name',old_price='$old_price',current_price='$new_price',category='$category' WHERE id = '$id' ";
                $result = mysqli_query($connection, $query);

                header("location:products.php");
                

            }
            

        }

        $select_query = "SELECT * FROM products WHERE id = '$id'   ";
        $select_result = mysqli_query($connection, $select_query);

        $row = mysqli_fetch_assoc($select_result);
  
  
  ?>

  <br><br>


    
    <div class="container">

        


        <form action="" method="post" enctype="multipart/form-data">


            <label for="">PRODUCT</label>
            <input type="text" class="form-control" name="product" value="<?php  echo $row['product']   ?>"><br>

            <label for="">DETAILS</label>
            <input type="text" class="form-control" name="details" value="<?php  echo $row['details']   ?>"><br>

            <label for="">IMAGE</label>
            <input type="file" class="form-control" name="photo"><br>

            <label for="">OLD PRICE</label>
            <input type="text" class="form-control" name="old_price" value="<?php  echo $row['old_price']   ?>"><br>

            <label for="">CURRENT PRICE</label>
            <input type="text" class="form-control" name="new price" value="<?php  echo $row['current_price']   ?>"><br>

            <label for="">CATEGORY</label>
            
            <select name="category" id="" class="form-control">
                
                <option  value="<?php  echo $row['category']   ?>"><?php  echo $row['category']   ?></option>
                <option value="cat">Cat</option>
                <option value="dog">Dog</option>
                <option value="parrot">Parrot</option>
                <option value="rabit">Rabit</option>
                <option value="fish">Fish</option>
                <option value="medicine">Medicine</option>
                <option value="foods">Foods</option>

            </select><br>

            <button type="submit" class="btn btn-primary form-control" name="btn-edit">Create</button>


        </form>



    
    </div>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>