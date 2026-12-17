<?php
include_once('con.php');

@$id=$_GET['id'];

$dis="SELECT * FROM emp_detail WHERE s_no=$id";
$con=mysqli_query($result,$dis);

$data_fetch=mysqli_fetch_assoc($con);


if(isset($_POST['btn'])){
  $name=$_POST['n'];
  $email=$_POST['e'];

  $update="UPDATE emp_detail SET name='$name', email='$email' WHERE s_no=$id";
  $ch=mysqli_query($result,$update);

  if($ch){
    echo 'Data updated successfully <br>';
    echo "<a href='display.php'>Database Table</a>";
  }
  else{
    echo 'Something is wrong';
  }
}
// if(isset($_POST['btn'])){
//   $name=$_POST['n'];
//   $email=$_POST['e'];

//   $delete="DELETE FROM emp_detail WHERE s_no=$id";
//   $ch1=mysqli_query($result,$delete);

//   if($ch1){
//     echo "Deleted successfully";
//   }
//   else{
//     echo 'Error';
//   }
// }


?>

<form action="" method='post'>
  <br>
  <input type="text" name="n" placeholder="Name" value="<?php echo $data_fetch['name']?>">
  <br><br>
  <input type="email" name="e" placeholder="Email" value="<?php echo $data_fetch['email']?>">
  <br><br>
  <input type="submit" name="btn" placeholder="Login">
  
</form>