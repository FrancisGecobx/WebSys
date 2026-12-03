<?php
$conn = mysqli_connect("localhost", "root", "", "jpcs");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
