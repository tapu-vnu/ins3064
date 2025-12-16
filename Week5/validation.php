<?php
session_start();

/* Connect to the database */
$con = mysqli_connect('localhost', 'root', '', 'LoginReg1');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

/* Get data from the login form */
$name = $_POST['user'];
$pass = $_POST['password'];

/* Query user from the database */
$s = "SELECT * FROM userReg WHERE name='$name'";
$result = mysqli_query($con, $s);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    
    // Verify the hashed password
    if (password_verify($pass, $row['password'])) {
        $_SESSION['username'] = $name;
        header('Location: home.php');
        exit();
    } else {
        echo "Incorrect password!";
    }
} else {
    echo "Username does not exist!";
}

mysqli_close($con);
?>
