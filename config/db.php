<?php
session_start();
$conn = mysqli_connect("localhost:3307", "root", "", "pip_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
?>