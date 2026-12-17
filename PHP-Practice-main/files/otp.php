<?php
  $otp=2548;
  if(isset($_POST['verify'])){
    $user_otp=$_POST['otp'];
    if($user_otp==$otp){
      include('balance.php');
      
      }
      else{
        echo 'Wrong OTP';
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
      /* border: gray 1px none; */
      box-shadow: 2px 2px 5px 2px rgb(210, 208, 208);
    }
    input{
      padding: 12px;
      margin-top: 0.1rem;
      border: none;
      box-shadow: 1px 1px 1px gray;
      border-radius: 8px;
      width: 50%;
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
  <form action="balance.php" method="post">
    <p>Your OTP: <b>2548</b></p>
    <input type="text" name="otp">
    <input type="submit" name="verify" value="Verify" id="btn">
  </form>
</body>
</html>