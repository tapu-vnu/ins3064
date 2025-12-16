<?php
session_start();

/* Connect to the database */
$con = mysqli_connect('localhost', 'root', '', 'LoginReg');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

/* Get data from the form */
$name = $_POST['name'];
$pass = $_POST['password'];
$student_id = $_POST['student_id'];
$class_name = $_POST['class_name'];
$country = $_POST['country'];

/* Check if the username already exists */
$s = "SELECT * FROM userReg WHERE name='$name'";
$result = mysqli_query($con, $s);
$num = mysqli_num_rows($result);

if ($num == 1) {
    echo "Username already exists!";
} else {
    /* Hash the password before saving */
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    /* Add the new user to the database */
    $reg = "INSERT INTO userReg (name, password, student_id, class_name, country)
            VALUES ('$name', '$hashed_pass', '$student_id', '$class_name', '$country')";

    if (mysqli_query($con, $reg)) {
        echo "Registration successful!";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

/* Close the connection */
mysqli_close($con);
?>
