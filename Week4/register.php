<?php
include("db_connect.php");

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check_stmt = $link->prepare("SELECT id FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        echo "Error: Username exist.";
    } else {
        
        $insert_stmt = $link->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        
        $insert_stmt->bind_param("ss", $username, $hashed_password);

        if ($insert_stmt->execute()) {
            echo "Registered successful.Login right now.";
        } else {
            echo "Error " . $insert_stmt->error;
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>
    <h2>Register</h2>
    <form action="" method="post">
        <label for="username">Username</label>
        <input type="text" name="username" required> <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" required> <br><br>

        <input type="submit" name="register" value="Register">
    </form>
</body>
</html>   