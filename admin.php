<?php

@include 'config.php';

session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_GET['logout'])){
   unset($user_id);
   session_destroy();
   header('location:login.php');
};

if(isset($_POST['add_product'])){
   $p_name = $_POST['p_name'];
   $p_price = $_POST['p_price'];
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'uploaded_img/'.$p_image;

   $insert_query = mysqli_query($conn, "INSERT INTO `products`(name, price, image) VALUES('$p_name', '$p_price', '$p_image')") or die('query failed');

   if($insert_query){
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'product add succesfully';
   }else{
      $message[] = 'could not add the product';
   }
};

if(isset($_GET['delete_user'])){
   $delete_user_id = $_GET['delete_user'];
   $delete_user_query = mysqli_query($conn, "DELETE FROM `user_form` WHERE id = $delete_user_id ") or die('query failed');
   if($delete_user_query){
      header('location:admin.php');
      $message[] = 'User account has been deleted';
   }else{
      header('location:admin.php');
      $message[] = 'User account could not be deleted';
   }
};

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id ") or die('query failed');
   if($delete_query){
      header('location:admin.php');
      $message[] = 'product has been deleted';
   }else{
      header('location:admin.php');
      $message[] = 'product could not be deleted';
   };
};

if(isset($_POST['update_product'])){
   $update_p_id = $_POST['update_p_id'];
   $update_p_name = $_POST['update_p_name'];
   $update_p_price = $_POST['update_p_price'];
   $update_p_image = $_FILES['update_p_image']['name'];
   $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
   $update_p_image_folder = 'uploaded_img/'.$update_p_image;

   $update_query = mysqli_query($conn, "UPDATE `products` SET name = '$update_p_name', price = '$update_p_price', image = '$update_p_image' WHERE id = '$update_p_id'");

   if($update_query){
      move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
      $message[] = 'product updated succesfully';
      header('location:admin.php');
   }else{
      $message[] = 'product could not be updated';
      header('location:admin.php');
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>BIG 4 K-MERCH</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/styles.css">

</head>
<body>
   
<?php

if(isset($message)){
   foreach($message as $message){
      echo '<div class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
   };
};

?>

<header class="header">

   <div class="flex">

      <a href="#" class="logo">BIG 4 K-MERCH</a>

      <nav class="navbar">

         <a href="#dashboard">WELCOME ADMIN</a>
         <a href="index.php?logout=<?php echo $user_id; ?>" onclick="return confirm('are your sure you want to logout?');" >LOGOUT</a>
         
      </nav>

   </div>

</header>

<section id="dashboard" class="dashboard">
   <h1 class="heading">d a s h b o a r d</h1>
   <div class="stats-container">
      <div class="stat-box">
         <h4>Users</h4>
         <?php
            $total_users_query = mysqli_query($conn, "SELECT COUNT(id) as total_users FROM `user_form`");
            $total_users = mysqli_fetch_assoc($total_users_query)['total_users'];
            echo "<p>$total_users</p>";
         ?>
      </div>
      <div class="stat-box">
         <h4>Products</h4>
         <?php
            $total_products_query = mysqli_query($conn, "SELECT COUNT(id) as total_products FROM `products`");
            $total_products = mysqli_fetch_assoc($total_products_query)['total_products'];
            echo "<p>$total_products</p>";
         ?>
      </div>
      <div class="stat-box">
         <h4>Orders</h4>
         <?php
            $total_orders_query = mysqli_query($conn, "SELECT COUNT(id) as total_orders FROM `order`");
            $total_orders = mysqli_fetch_assoc($total_orders_query)['total_orders'];
            echo "<p>$total_orders</p>";
         ?>
      </div>
      <div class="stat-box">
         <h4>Total Sales</h4>
         <?php
            $total_sales_query = mysqli_query($conn, "SELECT SUM(total_price) AS total_sales FROM `order`");
            $total_sales_row = mysqli_fetch_assoc($total_sales_query);
            $total_sales = $total_sales_row['total_sales'];
            echo "<p>$total_sales</p>";
         ?>
      </div>
   </div>
</section>


<section id="user" class="user-table">
<h1 class="heading">u s e r s</h1>
         <table>
            <thead>
               <th>ID</th>
               <th>Name</th>
               <th>Email</th>
               <th>Action</th>
            </thead>
            <tbody>
               <?php
                  $select_users = mysqli_query($conn, "SELECT * FROM `user_form`");
                  if(mysqli_num_rows($select_users) > 0){
                     while($user_row = mysqli_fetch_assoc($select_users)){
               ?>
               <tr>
                  <td><?php echo $user_row['id']; ?></td>
                  <td><?php echo $user_row['name']; ?></td>
                  <td><?php echo $user_row['email']; ?></td>
                  <td>
                     <a href="admin.php?delete_user=<?php echo $user_row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user account?');"> <i class="fas fa-trash"></i> Delete </a>
                  </td>
               </tr>
               <?php
                  };
               } else {
                  echo "<tr><td colspan='4'>No user accounts found</td></tr>";
               }
               ?>
            </tbody>
         </table>
      </section>

   </div>

   <section class="order-table">
   <h1 class="heading">O r d e r s</h1>
   <table>
      <thead>
         <th>ID</th>
         <th>Name</th>
         <th>Number</th>
         <th>Email</th>
         <th>Method</th>
         <th>Street</th>
         <th>City</th>
         <th>Country</th>
         <th>Pin Code</th>
         <th>Products ordered</th>
         <th>Total Price</th>
      </thead>
      <tbody>
         <?php
            $select_orders = mysqli_query($conn, "SELECT * FROM `order`");
            if(mysqli_num_rows($select_orders) > 0){
               while($order_row = mysqli_fetch_assoc($select_orders)){
         ?>
         <tr>
            <td><?php echo $order_row['id']; ?></td>
            <td><?php echo $order_row['name']; ?></td>
            <td><?php echo $order_row['number']; ?></td>
            <td><?php echo $order_row['email']; ?></td>
            <td><?php echo $order_row['method']; ?></td>
            <td><?php echo $order_row['flat']; ?></td>
            <td><?php echo $order_row['city']; ?></td>
            <td><?php echo $order_row['country']; ?></td>
            <td><?php echo $order_row['pin_code']; ?></td>
            <td><?php echo $order_row['total_products']; ?></td>
            <td><?php echo $order_row['total_price']; ?></td>
         </tr>
         <?php
               }
            } else {
               echo "<tr><td colspan='13'>No orders found</td></tr>";
            }
         ?>
      </tbody>
   </table>
</section>

<h1 class="heading">P R O D U C T S</h1>

<div class="container">

<section>

<form action="" method="post" class="add-product-form" enctype="multipart/form-data">
   <h3>add a new product</h3>
   <input type="text" name="p_name" placeholder="product name" class="box" required>
   <input type="number" name="p_price" min="0" placeholder="product price" class="box" required>
   <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
   <input type="submit" value="add the product" name="add_product" class="btn">
</form>

</section>


<section class="display-product-table">
   <table>

      <thead>
         <th>product image</th>
         <th>product name</th>
         <th>product price</th>
         <th>action</th>
      </thead>

      <tbody>
         <?php
         
            $select_products = mysqli_query($conn, "SELECT * FROM `products`");
            if(mysqli_num_rows($select_products) > 0){
               while($row = mysqli_fetch_assoc($select_products)){
         ?>

         <tr>
            <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>₱<?php echo $row['price']; ?></td>
            <td>
               <a href="admin.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('are your sure you want to delete this?');"> <i class="fas fa-trash"></i> delete </a>
               <a href="admin.php?edit=<?php echo $row['id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> update </a>
            </td>
         </tr>

         <?php
            };    
            }else{
               echo "<div class='empty'>no product added</div>";
            };
         ?>
      </tbody>
   </table>

</section>

<section class="edit-form-container">

   <?php
   
   if(isset($_GET['edit'])){
      $edit_id = $_GET['edit'];
      $edit_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = $edit_id");
      if(mysqli_num_rows($edit_query) > 0){
         while($fetch_edit = mysqli_fetch_assoc($edit_query)){
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <img src="uploaded_img/<?php echo $fetch_edit['image']; ?>" height="200" alt="">
      <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
      <input type="text" class="box" required name="update_p_name" value="<?php echo $fetch_edit['name']; ?>">
      <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo $fetch_edit['price']; ?>">
      <input type="file" class="box" required name="update_p_image" accept="image/png, image/jpg, image/jpeg">
      <input type="submit" value="update the prodcut" name="update_product" class="btn">
      <input type="reset" value="cancel" id="close-edit" class="option-btn">
   </form>

   <?php
            };
         };
         echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
      };
   ?>




<!-- custom js file link  -->
<script src="js/script.js"></script>



</body>
</html>