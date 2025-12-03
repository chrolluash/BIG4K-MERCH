<?php

include 'config.php';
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
      echo '<div class="message" onclick="this.remove();">'.$message.'</div>';
   }
}
?>

<?php include 'header.php'; ?>

<?php
      $select_user = mysqli_query($conn, "SELECT * FROM `user_form` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };
   ?>

<section class="home">
    <div class="home-content">
        
        <h1>WELCOME, <span><?php echo $fetch_user['name']; ?></h1>

        <p>Where 4 big companies merch in<br> 
           k-pop industry combine.</p>
    <br>
    <br>
    <br>
    <br>
    <div class="btn-box">
      <a href="index.php?logout=<?php echo $user_id; ?>" onclick="return confirm('are your sure you want to logout?');" class="btn-1">LOGOUT</a>
   </div>
    </div>
    <br>
    <br>
    <br>
    <div class="img-box">
        <img src="images/logos/4klogo.png" alt="">
    </div>
    </section>

    <br>

    <?php include 'footer.php'; ?>
    
</body>
</html