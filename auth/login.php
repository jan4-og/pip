<?php 
// session_start(); 
/** @var mysqli $conn */
include '../config/db.php'; 

date_default_timezone_set('Asia/Manila');
// $hour = date('H');
$hour = 22;
$is_night = ($hour >= 18 || $hour < 6);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    
    $user_input = (isset($_POST['identity'])) ? mysqli_real_escape_string($conn, $_POST['identity']) : '';
    $pass = (isset($_POST['password'])) ? $_POST['password'] : '';

    if (!empty($user_input) && !empty($pass)) {
        $sql = "SELECT * FROM users WHERE username='$user_input' OR email='$user_input' LIMIT 1";
        $res = $conn->query($sql);

        if($res && $res->num_rows > 0){
            $user_data = $res->fetch_assoc();
            
            if(password_verify($pass, $user_data['password'])){
                $_SESSION['user_id'] = $user_data['id'];
                $_SESSION['username'] = $user_data['username'];
                header("Location: ../dashboard.php");
                exit();
            } else {
                $error = "Wrong password for this nest!";
            }
        } else {
            $error = "We couldn't find that user.<br>Please check your username/email and try again!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon.png">
    <title>PIP — Login</title>
</head>
<body class="<?php echo $is_night ? 'night-mode' : 'day-mode'; ?>">
    <div class="split-container">
        <div class="left-side">
            <div class="sky-text-wrapper">
                <?php if($is_night): ?>
                    <h1>Welcome Back!</h1>
                    <p>The night is deep, but your brood is waiting.<br>Keep tending to your tasks before they turn to stone.</p>
                <?php else: ?>
                    <h1>Welcome Back!</h1>
                    <p>Ready to check on your eggs? The sun is up,<br>and it's the perfect time to hatch some progress.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="right-side">
            <div class="auth-card">
                <h1>Login</h1>
                <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form method="POST" action="login.php">
                    <input type="text" name="identity" placeholder="Username/Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login">START LAYING TASKS</button>
                </form>
                
                <p>Are you a new PIPmom? <a href="../index.php">Register Here</a></p>
            </div>
        </div>
    </div>
</body>
</html>