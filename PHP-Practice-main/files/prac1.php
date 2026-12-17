<?php
@$btn=$_POST['btn'];
if (isset($btn)){
  $a=$_POST['n'];
  $b=$_POST['e'];
  echo "your name: <font color='red'>$a</font><br> your email:<font color='red'> $b</font>";
  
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
    <label>Name</label>
    <input type="text" name="n">
    <br>
    <label for="">Email</label>
    <input type="email" name="e">
    <br>
    <input type="submit" name="btn" id="">
  </form>
</body>
</html>