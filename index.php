<?php
// Redirect to students page by default
header('Location: students.php');
exit;

// Include the configuration file
require_once __DIR__ . '/config.php';

// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is already logged in, if yes redirect to appropriate page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    if($_SESSION["role"] === "admin") {
        header("location: " . BASE_URL . "/admin/dashboard.php");
    } else {
        header("location: " . BASE_URL . "/user/dashboard.php");
    }
    exit;
}


// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";
$registration_success = false;

// Check if user just registered successfully
if(isset($_GET["registered"]) && $_GET["registered"] == 1) {
    $registration_success = true;
}

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if username is empty
    if(empty(trim($_POST["username"]))) {
        $username_err = "Please enter username.";
    } else {
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)) {
        // Prepare a select statement
        $sql = "SELECT user_id, username, password, role, status FROM users WHERE username = :username";
        
        if($stmt = $pdo->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(":username", $param_username, PDO::PARAM_STR);
            
            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()) {
                // Check if username exists, if yes then verify password
                if($stmt->rowCount() == 1) {
                    if($row = $stmt->fetch()) {
                        $id = $row["user_id"];
                        $username = $row["username"];
                        $hashed_password = $row["password"];
                        $role = $row["role"];
                        $status = $row["status"];
                        
                        // Check if account is suspended
                        if($status === "suspended") {
                            $login_err = "Your account has been suspended. Please contact an administrator.";
                        } else if(password_verify($password, $hashed_password)) {
                            // Password is correct, start a new session
                            if (session_status() == PHP_SESSION_NONE) {
                                session_start();
                            }
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["user_id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["role"] = $role;
                            $_SESSION["status"] = $status; // Store status in session for easy access
                            
                            // Redirect user to appropriate page based on role
                            if($role === "admin") {
                                // Admin goes to admin dashboard
                                header("location: " . BASE_URL . "/admin/dashboard.php");
                            } else {
                                // Regular user goes to user dashboard
                                header("location: " . BASE_URL . "/user/dashboard.php");
                            }
                        } else {
                            // Password is not valid
                            $login_err = "Invalid username or password.";
                        }
                    }
                } else {
                    // Username doesn't exist
                    $login_err = "Invalid username or password.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            unset($stmt);
        }
    }
    
    // Close connection
    unset($pdo);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocCollab - Login</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="logo">
                <h1>DocCollab</h1>
                <p>Collaborative Document Editing</p>
            </div>
            
            <?php 
            if(!empty($login_err)){
                echo '<div class="alert alert-danger">' . $login_err . '</div>';
            }        
            
            if($registration_success){
                echo '<div class="alert alert-success">Registration successful! You can now log in with your credentials.</div>';
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                    <span class="invalid-feedback"><?php echo $username_err; ?></span>
                </div>    
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $password_err; ?></span>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
                <p>Don't have an account? <a href="<?php echo BASE_URL; ?>/register.php">Sign up now</a>.</p>
            </form>
        </div>
    </div>
</body>
</html>
