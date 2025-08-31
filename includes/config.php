<?php

$conn = mysqli_connect('localhost', 'root', '', 'sangucheria_miguelom');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>