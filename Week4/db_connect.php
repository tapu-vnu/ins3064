<?php
$link = mysqli_connect("localhost", "root","" ) or die(mysqli_connect_error());

mysqli_select_db($link, "login_demo") or die("Could not opne the db" . mysqli_error($lnl));
?>