<?php

if(isset($_POST['username']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user_pass = 1234;

    if($username=="admin" && $password==$user_pass)
    {
        $otp = rand(1000,9999);

        echo "<h3>Your OTP is : $otp</h3>";

        echo '
        <form action="bank.php" method="post">
            Enter OTP:
            <input type="text" name="otp" required>

            <input type="hidden" name="realotp" value="'.$otp.'">

            <br><br>
            <input type="submit" value="Verify">
        </form>';
    }
    else
    {
        echo "Invalid Username or Password";
    }
}

if(isset($_POST['otp']))
{
    $otp_user = $_POST['otp'];
    @$realotp = $_POST['realotp'];

    if($otp_user == $realotp)
    {
        echo "<h2>Login Successful</h2>";
        echo '<a href="bank.php">Go to Bank System</a>';
    }
    else
    {
        echo "Wrong OTP";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Form</h2>

<form action="bank.php" method="post">
    Username:
    <input type="text" name="username" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

</body>
</html>