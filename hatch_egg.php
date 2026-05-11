<?php
include 'config/db.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("UPDATE eggs SET status = 'hatched' WHERE id = $id");
}
header("Location: dashboard.php");
?>