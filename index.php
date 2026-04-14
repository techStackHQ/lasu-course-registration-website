<?php
// session_start();

// if ($_SERVER["REQUEST_METHOD"] === "POST") {
//     $matric = trim($_POST['matric']);
//     $password = trim($_POST['password']);

//     // Connect to database
//     $conn = new mysqli('localhost', 'root', '', 'lasu_portal');
//     if ($conn->connect_error) {
//         die("Connection failed: " . $conn->connect_error);
//     }

//     // Check user
//     $stmt = $conn->prepare("SELECT * FROM students WHERE matric = ?");
//     $stmt->bind_param("s", $matric);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $user = $result->fetch_assoc();

//     if ($user && password_verify($password, $user['password'])) {
//         $_SESSION['student'] = $user['full_name'];
//         header("Location: dashboard.php");
//         exit();
//     } else {
//         $error = "Invalid Matric Number or Password.";
//     }
// }


session_start();

// ✅ If already logged in, redirect to dashboard
if (isset($_SESSION["student"])) {
    header("Location: dashboard.php");
    exit();
}



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST['matric']);
    $password = trim($_POST['password']);

    // Connect to database
    $conn = new mysqli('localhost', 'root', '', 'lasu_portal');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Use correct table name "user"
    $stmt = $conn->prepare("SELECT * FROM user WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['student'] = $user['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        // ✅ Specific message for wrong matric number
        $error = "This matric number does not exist.";
    }

    $stmt->close();
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LASU Course Registration Portal - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="landing-container">
        <div class="container">
            <div class="info-section">
                <div class="logo"><img src="img/lasu_logo copy.png" alt="LASU Logo"></div>
                <h1>Welcome to LASU Course Registration Portal</h1>
                <p>Access your student portal <br>to register your courses <br>and track your progress.</p>
            </div>

            <div class="form-section">
                <div class="form-container active" id="loginForm">
                    <h2>Login</h2>
                    <p class="subtitle">Access your student account</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-error show"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="matric">Matric Number</label>
                            <input type="text" id="matric" name="matric" placeholder="e.g., 190101001" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn">Login</button>
                    </form>

                    <p class="toggle-text">
                        Don’t have an account? <a href="register.php" class="toggle-link">Create Account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
