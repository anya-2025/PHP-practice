<?php
$a=$_POST['a'];
if($a>0 && $a<=12){
  echo "Child";
}
else if($a>=13 && $a<=19){
  echo "Teenage";
}
else if($a>=20 && $a<=59){
  echo "Adult";
}
else if($a>=60){
  echo "Senior Citizen";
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
    <label for="">Name</label>
    <input type="text" name="n">
    <br>
    <label for="">Age</label>
    <input type="number" name="a">
    <br>
    <input type="submit" name="btn" value="Click">
  </form>
</body>
</html>