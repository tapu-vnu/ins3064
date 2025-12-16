<?php
include("db_connect.php");

if (isset($_POST['login']))  {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($link, $query);

    if (mysqli_num_rows($result) == 1) {
        echo("Login sucessful");    
    } else {
        echo "wrong infor";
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
    <h2>Login</h2>
    <form action="" method="post">
        <lable for="">Username</lable>
        <input type="text" name="username" required> <br><br>
        <lable for="">Password</lable>
        <input type="password" name="password" id="" required> <br><br>

        <input type="submit" name="login" value="Login">
</form>
</body>
</html>    