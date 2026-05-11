<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $check = $conn->query("SELECT deadline FROM eggs WHERE id = $id");
    $row = $check->fetch_assoc();
    $today = date('Y-m-d');

    if ($status == 'egg' && $row['deadline'] < $today) {
        header("Location: dashboard.php?error=invalid_move");
        exit();
    }

    $conn->query("UPDATE eggs SET status = '$status' WHERE id = $id");
}
header("Location: dashboard.php");
exit();