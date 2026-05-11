<?php 
// session_start()
include 'config/db.php'; 

if(!isset($_SESSION['user_id'])) { 
    header("Location: auth/login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if(isset($_GET['toggle_mode'])) {
    $_SESSION['mode'] = ($_SESSION['mode'] == 'night') ? 'day' : 'night';
    header("Location: dashboard.php");
    exit();
}

if(!isset($_SESSION['mode'])) {
    date_default_timezone_set('Asia/Manila');
    $hour = date('H');
    $_SESSION['mode'] = ($hour >= 18 || $hour < 6) ? 'night' : 'day';
}

$current_mode = $_SESSION['mode'];

if(isset($_POST['add_egg'])){
    $task = mysqli_real_escape_string($conn, $_POST['task_name']);
    $deadline = $_POST['deadline'];
    $category = $_POST['category'];
    $conn->query("INSERT INTO eggs (user_id, task_name, deadline, category, status) VALUES ('$user_id', '$task', '$deadline', '$category', 'egg')");
    header("Location: dashboard.php");
    exit();
}

$eggs = $conn->query("SELECT * FROM eggs WHERE user_id = '$user_id' ORDER BY deadline ASC");
$today = date('Y-m-d');

$count_inc    = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'egg' AND deadline >= '$today'")->fetch_assoc()['total'];
$count_crack  = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'cracking' AND deadline >= '$today'")->fetch_assoc()['total'];
$count_chicks = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'hatched' AND deadline >= '$today'")->fetch_assoc()['total'];

$count_foss        = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'egg' AND deadline < '$today'")->fetch_assoc()['total'];
$count_foss_crack  = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'cracking' AND deadline < '$today'")->fetch_assoc()['total'];
$count_dinos       = $conn->query("SELECT COUNT(*) as total FROM eggs WHERE user_id = '$user_id' AND status = 'hatched' AND deadline < '$today'")->fetch_assoc()['total'];

$eggs = $conn->query("SELECT *, 
    CASE 
        WHEN deadline < '$today' AND status != 'hatched' THEN 1
        WHEN status = 'egg' AND deadline >= '$today' THEN 2
        WHEN status = 'cracking' AND deadline >= '$today' THEN 3
        WHEN status = 'hatched' THEN 4
        ELSE 5
    END AS sort_priority
    FROM eggs 
    WHERE user_id = '$user_id' 
    ORDER BY sort_priority ASC, deadline ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>PIP — Dashboard</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.png">
</head>
<body class="<?php echo $current_mode; ?>-mode dashboard-view">
    <div class="background-underlay"></div>    

    <div class="dashboard-container">
        
        <header class="top-nav">
            <div class="nav-content">
                <div class="logo-section">
                    <img src="assets/favicon_tp.png" alt="PIP Logo" class="header-logo">
                </div>

                <div class="nav-controls">
                    <a href="dashboard.php?toggle_mode=1" class="mode-toggle-btn" title="Toggle Day/Night">
                        <?php echo ($current_mode == 'night') ? '☀️' : '🌙'; ?>
                    </a>
                    <a href="auth/logout.php" class="logout-link">Logout</a>
                </div>
            </div>
        </header>

        <main class="central-wrapper">
            <section class="greeting-area">
                <h1 class="sky-header">
                    <?php echo ($current_mode == 'night') ? "How are you, $username?" : "Good Day, $username!"; ?>
                </h1>
                <p class="sky-desc">
                    <?php echo ($current_mode == 'night') 
                        ? "Ready to check on your eggs? Keep tending to your tasks before they fossilize." 
                        : "Ready to check on your eggs? The sun is up, and it's the perfect time to hatch some progress."; ?>
                </p>
            </section>

            <div class="stats-container">
                <div class="stats-column">
                    <h3 class="stats-title">NORMAL STATS</h3>
                    <div class="stats-row">
                        <div class="stat-item"><span>Incubating</span><strong><?php echo $count_inc; ?></strong></div>
                        <div class="stat-item"><span>Cracking</span><strong><?php echo $count_crack; ?></strong></div>
                        <div class="stat-item"><span>Chicks</span><strong><?php echo $count_chicks; ?></strong></div>
                    </div>
                </div>
                <div class="stats-column fossil-highlight">
                    <h3 class="stats-title">FOSSILIZED STATS</h3>
                    <div class="stats-row">
                        <div class="stat-item"><span>Fossilized</span><strong><?php echo $count_foss; ?></strong></div>
                        <div class="stat-item"><span>Cracking Fossil</span><strong><?php echo $count_foss_crack; ?></strong></div>
                        <div class="stat-item"><span>Dinochicks</span><strong><?php echo $count_dinos; ?></strong></div>
                    </div>
                </div>
            </div>

            <div class="auth-card dash-card wide-card">
                <h3>Lay a New Egg</h3>
                <form method="POST" class="dash-form-inline">
                    <input type="text" name="task_name" placeholder="What's the task?" required>
                    <input type="date" name="deadline" min="<?php echo $today; ?>" value="<?php echo $today; ?>" required>
                    <select name="category" class="pip-select" required>
                        <option value="" disabled selected>Category</option>
                        <option value="School">School</option>
                        <option value="Work">Work</option>
                        <option value="Personal">Personal</option>
                    </select>
                    <button type="submit" name="add_egg">START LAYING TASKS</button>
                </form>
            </div>

            <div class="brood-area">
                <table class="egg-table wide-table">
                    <thead>
                        <tr>
                            <th>Stage</th>
                            <th>Task Details</th>
                            <th>Deadline</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $eggs->fetch_assoc()): 
                            $db_status = $row['status'];
                            $deadline = $row['deadline'];
                            $is_overdue = ($deadline < $today && $db_status != 'hatched');
                            
                            $row_class = $is_overdue ? "stage-fossilized" : "";
                            $display_emoji = "🥚";
                            if($db_status == 'cracking') $display_emoji = "🐣";
                            if($db_status == 'hatched') $display_emoji = ($deadline < $today) ? "🦖" : "🐥";
                        ?>
                        <tr class="<?php echo $row_class; ?>">
                            <td>
                                <form action="update_status.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        <?php if($is_overdue): ?>
                                            <option disabled selected>🦴 Fossilized</option>
                                        <?php else: ?>
                                            <option value="egg" <?php if($db_status == 'egg') echo 'selected'; ?>>🥚 Incubating</option>
                                        <?php endif; ?>
                                        
                                        <option value="cracking" <?php if($db_status == 'cracking') echo 'selected'; ?>>🐣 Cracking</option>
                                        <option value="hatched" <?php if($db_status == 'hatched') echo 'selected'; ?>>
                                            <?php echo ($deadline < $today) ? '🦖 Hatched' : '🐥 Hatched'; ?>
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td class="task-cell"><?php echo htmlspecialchars($row['task_name']); ?></td>
                            <td class="no-wrap-cell"><?php echo date('M d, Y', strtotime($deadline)); ?></td>
                            <td class="no-wrap-cell"><span class="badge"><?php echo $row['category']; ?></span></td>
                            <td>
                                <select onchange="location = this.value;" class="action-select">
                                    <option value="" selected disabled>Manage</option>
                                    <option value="edit_egg.php?id=<?php echo $row['id']; ?>">Edit</option>
                                    <option value="delete_egg.php?id=<?php echo $row['id']; ?>">Delete</option>
                                </select>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>