<?php
include "connection.php"; // file này chứa biến $link = mysqli_connect(...)
if (!$link) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Account Management</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        body { background-color: #f7f7f7; padding: 20px; }
        h2 { margin-bottom: 20px; }
        .table th, .table td { vertical-align: middle !important; }
    </style>
</head>

<body>
<div class="container">
    <div class="row">
        <!-- FORM COLUMN -->
        <div class="col-lg-4 col-md-6">
            <h2>User Data Form</h2>
            <form method="post">
                <div class="form-group">
                    <label for="firstname">First Name:</label>
                    <input type="text" class="form-control" id="firstname" placeholder="Enter first name" name="firstname" required>
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name:</label>
                    <input type="text" class="form-control" id="lastname" placeholder="Enter last name" name="lastname" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact:</label>
                    <input type="text" class="form-control" id="contact" placeholder="Enter contact number" name="contact" required>
                </div>

                <div class="btn-group">
                    <button type="submit" name="insert" class="btn btn-success">Insert</button>
                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</button>
                </div>
            </form>
        </div>

        <!-- TABLE COLUMN -->
        <div class="col-lg-8 col-md-6">
            <h2>Existing Users</h2>
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-primary">
                    <tr>
                        <th>#</th>
                        <th>Firstname</th>
                        <th>Lastname</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($link, "SELECT * FROM table1 ORDER BY id DESC");
                    if (mysqli_num_rows($res) > 0) {
                        while ($row = mysqli_fetch_array($res)) {
                            echo "<tr>";
                            echo "<td>{$row['id']}</td>";
                            echo "<td>{$row['firstname']}</td>";
                            echo "<td>{$row['lastname']}</td>";
                            echo "<td>{$row['email']}</td>";
                            echo "<td>{$row['contact']}</td>";
                            echo "<td><a href='edit.php?id={$row['id']}' class='btn btn-success btn-sm'>Edit</a></td>";
                            echo "<td><a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?')\">Delete</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>No records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- PHP for CRUD operations -->
<?php
// INSERT
if (isset($_POST["insert"])) {
    $firstname = mysqli_real_escape_string($link, $_POST["firstname"]);
    $lastname = mysqli_real_escape_string($link, $_POST["lastname"]);
    $email = mysqli_real_escape_string($link, $_POST["email"]);
    $contact = mysqli_real_escape_string($link, $_POST["contact"]);

    $query = "INSERT INTO table1 (firstname, lastname, email, contact) VALUES ('$firstname', '$lastname', '$email', '$contact')";
    mysqli_query($link, $query);
    echo "<script>window.location.href = window.location.href;</script>";
}

// UPDATE (update theo email)
if (isset($_POST["update"])) {
    $firstname = mysqli_real_escape_string($link, $_POST["firstname"]);
    $lastname = mysqli_real_escape_string($link, $_POST["lastname"]);
    $email = mysqli_real_escape_string($link, $_POST["email"]);
    $contact = mysqli_real_escape_string($link, $_POST["contact"]);

    $query = "UPDATE table1 SET firstname='$firstname', lastname='$lastname', contact='$contact' WHERE email='$email'";
    mysqli_query($link, $query);
    echo "<script>window.location.href = window.location.href;</script>";
}

// DELETE (delete theo email)
if (isset($_POST["delete"])) {
    $email = mysqli_real_escape_string($link, $_POST["email"]);
    $query = "DELETE FROM table1 WHERE email='$email'";
    mysqli_query($link, $query);
    echo "<script>window.location.href = window.location.href;</script>";
}
?>
</body>
</html>
