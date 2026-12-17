<?php
include_once('con.php');

@$id=$_GET['id'];
$delete_item="DELETE FROM emp_detail WHERE s_no=$id";

$check=mysqli_query($result,$delete_item);

if($check){
  echo 'Deleted Successfully! <br>';
  echo "<a href='display.php'>Database Table</a>";
}
else{
  echo "<script>alert('Error')</script>";
}



?>