<?php
$user_name="admin";
$pass_word=1234;
if(isset($_POST['btn'])){
  $enter_user=$_POST['user'];
  $enter_pass=$_POST['pass'];
  if($enter_user==$user_name && $enter_pass==$pass_word){
    // @$otp=rand(1000,9999);
    echo "Your OTP: <b>$otp<b>";
    echo '<form>
    <label>OTP</label>
    <input type="text" name="otp">
    </form>';
    @$user_otp=$_POST['otp'];
    if($user_otp==$otp){
      echo "Login Successfull!";
      echo '<a href="bank.php">Welcome</a>';
    }
    else{
      echo "Wrong otp";
    }
    
    }
    else{
      echo "Invalid username or password";
    }
}




?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="" method= "post">
    <label for="">Username</label>
    <input type="text" name= "user">
    <br>
    <label for="">Password</label>
    <input type="password" name= "pass">
    <br>
    <input type="submit" value= "Login" name= "btn">
  </form>
</body>
</html>