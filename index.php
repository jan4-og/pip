<?php 
include 'config/db.php'; 

date_default_timezone_set('Asia/Manila');
$hour = date('H');
// $hour = 7; // To set day mode for testing
// $hour = 19; // To set night mode for testing
$is_night = ($hour >= 18 || $hour < 6);

if(isset($_POST['register'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $check_query = "SELECT * FROM users WHERE username='$user' OR email='$email' LIMIT 1";
    $result = $conn->query($check_query);
    $existing_user = $result->fetch_assoc();

    if ($existing_user) {
        if ($existing_user['username'] === $user) {
            $error = "That username is already taken!";
        } else {
            $error = "That email is already registered!";
        }
    } 
    elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $user)) {
        $error = "Username must be alphanumeric or underscores.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/', $pass)) {
        $error = "Password requires: A, a, 0, & symbols.";
    }
    else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashed_pass')";
        
        if($conn->query($sql)) {
            header("Location: auth/login.php");
            exit();
        } else {
            $error = "Something went wrong. Try again!";
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>PIP — Register</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.png">
</head>
<body class="<?php echo $is_night ? 'night-mode' : 'day-mode'; ?>">
    <div class="split-container">
        <div class="left-side">
            <div class="sky-text-wrapper">
                <?php if($is_night): ?>
                    <h1>Good Evening!</h1>
                    <p>Welcome to PIP! Lay new tasks to begin the incubation process, nurture your progress to see those shells start cracking, and finish your goals to hatch a happy, thriving brood.</p>
                    <p style="margin: 75px 0 0 350px; color: white;">Neglected eggs fossilize. Don't let your deadlines become ancient history—who knows what kind of monster hatches from a cold nest?</p>
                <?php else: ?>
                    <h1>Good Day!</h1>
                    <p>Welcome to PIP! Lay new tasks to begin the incubation<br>process,nurture your progress to see those shells start cracking,<br>brand finish your goals to hatch a happy, thriving brood.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="right-side">
            <div class="auth-card">
                <h1>Register</h1>
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                <form method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="register">SUBMIT CREDENTIALS</button>
                </form>
                <p>Already a PIPmom? <a href="auth/login.php">Log In</a></p>
            </div>
        </div>
    </div>
</body>
</html>