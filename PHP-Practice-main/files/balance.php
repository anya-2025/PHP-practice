<?php

@$balance = 10000;
echo '<script>alert("Login Successfull!")</script>';

if(isset($_POST['dep']))
{
    $deposit = $_POST['dep'];

    $balance = $balance + $deposit;

    echo "<h3>Deposit Successful!</h3>";
    echo "Deposit Amount : ".$deposit."<br>";
    echo "Current Balance : ".$balance."<br><br>";
}

else if(isset($_POST['with']))
{
    $withdraw = $_POST['with'];

    if($withdraw <= $balance)
    {
        $balance = $balance - $withdraw;

        echo "<h3>Withdrawal Successful!</h3>";
        echo "Withdrawal Amount : ".$withdraw."<br>";
        echo "Current Balance : ".$balance."<br><br>";
    }
    else
    {
        echo "<h3>Insufficient Balance</h3>";
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank System</title>
    <style>
    .form{
      height: 100%;
      width: 30%;
      /* margin: 5rem auto; */
      padding: 1.5rem;
      font-size: 20px;
      /* border: gray 1px none; */
      box-shadow: 2px 2px 5px 2px rgb(210, 208, 208);
    }
    .form a{
        text-decoration:none;
        /* color:; */

    }

    </style>
</head>
<body>
<div class="form">
    <h3>Your Balance: 10000</h3>
    <a href="dep.html">Deposit Money</a>
    
    <br><br>
    
    <a href="with.html">Withdrawal Money</a>
    
    <br><br>
    
    <a href="balance.php">Check Balance</a>
</div>


</body>
</html>