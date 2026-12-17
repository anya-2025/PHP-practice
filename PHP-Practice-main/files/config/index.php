<?php
  include_once('con.php');
  
  if(isset($_POST['btn'])){
    echo "<style></style>";
    @$name=$_POST['n'];
    @$email=$_POST['e'];

    $data_insert="INSERT INTO emp_detail(name,email) values('$name','$email')";

    $check=mysqli_query($result,$data_insert);
    if($check){
      
      echo "<a href='display.php'> Database</a>";
      
      }
      else{
      echo 'Not Inserted';

    }

  }


?>
<link rel="stylesheet" href="style.css">
<form action="" method='post'>
  <input type="text" placeholder="Name" name='n'>
  <br><br>
  <input type="email" name="e" id="" placeholder='Email'>
  <br><br>
  <input type="submit" name="btn" value='Login'>

</form>