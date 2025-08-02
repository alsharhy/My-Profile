<?php
$conn = mysqli_connect('localhost', 'Admin', '123', 'profile');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>