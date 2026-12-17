<?php
$username="admin";
$password=1234;
if(isset($_POST['btn'])){
  $user=$_POST['user'];
  $pass=$_POST['pass'];
  if($user==$username && $pass==$password){
    include('otp.php');
  }
  else{
    echo 'Incorrect Username or Password';
  }
}





?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>

    form{
      height: 20%;
      width: 30%;
      margin: 5rem auto;
      padding: 2rem;
      font-size: 20px;
      border: gray 1px none;
      box-shadow: 2px 2px 5px 2px rgb(210, 208, 208);
    }
    input{
      padding: 12px;
      margin-top: 1rem;
      border: none;
      box-shadow: 1px 1px 1px gray;
      border-radius: 8px;
      width: 90%;
      color: black;
      font-weight: 550;
      background-color: #E8F1FE;
    }
    #btn{
      color: white;
      width: 15%;
      border: none;
      font-size: 15px;
      border-radius: 15px;
      background-color:#106DFC;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <form action="otp.php" method="post">
    <input type="text" name="user">
    <br>
    <input type="password" name="pass">
    <br>
    <input type="submit" value="Login" name="btn" id="btn">
    <p>Don't have an account? <a href="#">Register Here.</a></p>
  </form>
</body>
</html>