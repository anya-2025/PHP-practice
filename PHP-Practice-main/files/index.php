<?php

@$button=$_POST['btn'];

if(isset($button)){
    $a=$_POST['n'];
    $b=$_POST['e'];
    echo "Name: $a<br>Email: $b";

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
  <form action="index.php" method="post">
    <label for="">Name</label>
    <input type="text " name="n">
    <br>
    <label for="">Email</label>
    <input type="email" name="e">
    <br>
    <input type="submit" value="Register" name="btn">
  </form>
</body>
</html>