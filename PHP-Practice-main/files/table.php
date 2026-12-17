<?php
if(isset($_POST['btn'])){
  @$a=$_POST['value'];
  for($i=1;$i<=10;$i++){
    echo "$a x $i = ".$a*$i."<br>";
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
  <label for="">Enter your value </label>
  <input type="number" name="value" id="">
  <br>
  <input type="submit" name="btn">
  </form>
</body>
</html>