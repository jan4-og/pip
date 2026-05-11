<?php
include 'config/db.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM eggs WHERE id = $id");
}
header("Location: dashboard.php");
?>