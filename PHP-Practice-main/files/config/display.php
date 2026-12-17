<?php
include_once('con.php');

@$fetch="SELECT * FROM emp_detail";
@$show=mysqli_query($result,$fetch);


?>
<link rel="stylesheet" href="style.css">
<table border='2px' cellspacing='4px' cellpadding='4px'>
  <tr>
    <th>Serial Number</th>
    <th>Name</th>
    <th>Email</th>
    <th colspan='2'>Update/Delete</th>
  </tr>
<?php
if(mysqli_num_rows($show)){
  while ($row=mysqli_fetch_assoc($show)){
?>
<tr>
  <td><?php echo $row['s_no']?></td>
  <td><?php echo $row['name']?></td>
  <td><?php echo $row['email']?></td>
  <td><a href="update.php?id=<?php echo $row['s_no']?>">Update</a></td>
  <td><a href="delete.php?id=<?php echo $row['s_no']?>">Delete</a></td>
</tr>

<?php

  }
}

?>
</table>