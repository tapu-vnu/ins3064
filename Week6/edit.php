<?php
include "connection.php";

if (!$link) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Lấy ID từ URL
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$firstname = $lastname = $email = $contact = "";

// Truy vấn lấy thông tin người dùng
if ($id > 0) {
    $res = mysqli_query($link, "SELECT * FROM table1 WHERE id = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        $firstname = $row["firstname"];
        $lastname = $row["lastname"];
        $email = $row["email"];
        $contact = $row["contact"];
    } else {
        echo "<script>alert('Record not found!'); window.location='index.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Invalid ID!'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body style="background-color: #f7f7f7;">
<div class="container">
    <div class="col-lg-6 col-md-8 col-sm-10" style="margin-top: 40px;">
        <h2>Edit User Information</h2>
        <form method="post">
            <div class="form-group">
                <label for="firstname">First name:</label>
                <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>" required>
            </div>
            <div class="form-group">
                <label for="lastname">Last name:</label>
                <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo htmlspecialchars($lastname); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact:</label>
                <input type="text" class="form-control" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="index.php" class="btn btn-default">Back</a>
        </form>
    </div>
</div>

<?php
if (isset($_POST["update"])) {
    $firstname = mysqli_real_escape_string($link, $_POST["firstname"]);
    $lastname = mysqli_real_escape_string($link, $_POST["lastname"]);
    $email = mysqli_real_escape_string($link, $_POST["email"]);
    $contact = mysqli_real_escape_string($link, $_POST["contact"]);

    $query = "UPDATE table1 
              SET firstname='$firstname', lastname='$lastname', email='$email', contact='$contact'
              WHERE id=$id";

    if (mysqli_query($link, $query)) {
        echo "<script>alert('Record updated successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error updating record: " . mysqli_error($link) . "');</script>";
    }
}
?>
</body>
</html>
