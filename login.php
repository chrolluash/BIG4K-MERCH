<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

   $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];

      // Check if the email is for admin
      if($email == 'porschetinoco@gmail.com') {
         header('location: admin.php'); // Redirect to admin page
      } else {
         header('location: index.php'); // Redirect to regular user page
      }
   } else {
      $message[] = 'Incorrect password or email!';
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

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/loginsignup.css">
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message" onclick="this.remove();">'.$message.'</div>';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3>login</h3>
      <label>Email</label>
      <input type="email" name="email" required placeholder="enter email" class="box">
      <label>Password</label>
      <input type="password" name="password" required placeholder="enter password" class="box">
      <input type="submit" name="submit" class="btn" value="login">
      <p>doesn't have an account? <a href="signup.php">register now</a></p>
   </form>

</div>

</body>
</html>