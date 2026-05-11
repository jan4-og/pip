<?php 
include 'config/db.php'; 

if(!isset($_SESSION['user_id'])) { 
    header("Location: auth/login.php"); 
    exit(); 
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM eggs WHERE id = $id AND user_id = '$user_id'");
$egg = $result->fetch_assoc();

if (!$egg) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['update_egg'])) {
    $task = mysqli_real_escape_string($conn, $_POST['task_name']);
    $deadline = $_POST['deadline'];
    $category = $_POST['category'];

    $conn->query("UPDATE eggs SET task_name = '$task', deadline = '$deadline', category = '$category' WHERE id = $id");
    header("Location: dashboard.php");
    exit();
}

$current_mode = $_SESSION['mode'] ?? 'day';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css"> <title>Edit Task — PIP</title>
</head>
<body class="<?php echo $current_mode; ?>-mode dashboard-view">
    <div class="dashboard-container">
        <main class="central-wrapper">
            <section class="greeting-area">
                <h1 class="sky-header">Reshaping the Egg</h1>
                <p class="sky-desc">Adjust your task details below.</p>
            </section>

            <div class="auth-card wide-card">
                <h3>Edit Task Details</h3>
                <form method="POST" class="dash-form-inline">
                    <input type="text" name="task_name" value="<?php echo htmlspecialchars($egg['task_name']); ?>" required>
                    <input type="date" name="deadline" value="<?php echo $egg['deadline']; ?>" required>
                    <select name="category" class="pip-select" required>
                        <option value="School" <?php if($egg['category'] == 'School') echo 'selected'; ?>>School</option>
                        <option value="Work" <?php if($egg['category'] == 'Work') echo 'selected'; ?>>Work</option>
                        <option value="Personal" <?php if($egg['category'] == 'Personal') echo 'selected'; ?>>Personal</option>
                    </select>
                    <button type="submit" name="update_egg">SAVE CHANGES</button>
                    <a href="dashboard.php" style="text-decoration:none; color:#8D6E63; font-weight:bold; margin-left:10px;">CANCEL</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>