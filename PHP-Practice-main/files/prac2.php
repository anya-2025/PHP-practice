<?php
if(isset($_POST['btn'])){
  $a=$_POST['val'];
  $even=0;
  $odd=0;
  for($i=1;$i<=$a;$i++){
    if($i%2==0){
      $even++;
    }
    else{
      $odd++;
    }
  }
  echo "Total Even number: <b>$even</b> <br> Total Odd number: <b>$odd</b>";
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
  <form action="" method="post">
    <label for="">Enter your value</label>
    <input type="number" name="val" id="">
    <br>
    <input type="submit" name="btn">
  </form>
</body>
</html>