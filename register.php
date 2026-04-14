<?php
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $matric = trim($_POST['matric']);
    $email = trim($_POST['email']);
    $level = $_POST['level'];
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validate passwords
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Connect to database
        $conn = new mysqli('localhost', 'root', '', 'lasu_portal');
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Check if matric already exists - UPDATED TABLE NAME
        $check = $conn->prepare("SELECT * FROM user WHERE matric = ?");
        $check->bind_param("s", $matric);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Matric number already registered.";
        } else {
            // Insert user - UPDATED TABLE NAME
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO user (full_name, matric, email, level, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $full_name, $matric, $email, $level, $hashed_password);
            if ($stmt->execute()) {
                $success = "Account created successfully! You can now <a href='index.php'>Login</a>.";
            } else {
                $error = "Error creating account.";
            }
            $stmt->close();
        }
        $check->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LASU Course Registration Portal - Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="landing-container">
        <div class="container">
            <div class="info-section">
                <div class="logo"><img src="img/lasu_logo copy.png" alt="LASU Logo"></div>
                <h1>Register for LASU Course Portal</h1>
                <p>Fill in your details to create a student account.</p>
            </div>

            <div class="form-section">
                <div class="form-container active" id="signupForm">
                    <h2>Create Account</h2>
                    <p class="subtitle">Register as a new student</p>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success show"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-error show"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required
                            pattern="^[A-Z][a-z]+([-'][A-Za-z]+)*( [A-Z][a-z]+([-'][A-Z][a-z]+)*)*$"
                            title="Enter a valid name (e.g., Obinna Emmanuel)"
                            oninvalid="this.setCustomValidity('Enter a valid name (e.g., Anatulu-ihem Obinna Emmanuel)')"
                            oninput="this.setCustomValidity('')">
                        </div>

                        <div class="form-group">
                            <label for="matric">Matric Number</label>
                            <input type="text" id="matric" name="matric" placeholder="e.g., 23d/7cs/496" required
                            
                            oninvalid="this.setCustomValidity('Enter a valide matric number eg 23d/7cs/496')"
                            oninput="this.setCustomValidity('')">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="student@lasu.edu.ng" required  
                            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                            title="Please enter a valid email address (e.g. example@gmail.com)">
                        </div>

                        <div class="form-group">
                            <label for="level">Level</label>
                            <select id="level" name="level" required>
                                <option value="">Select Level</option>
                                <option value="100">100 Level</option>
                                <option value="200">200 Level</option>
                                <option value="300">300 Level</option>
                                <option value="400">400 Level</option>
                                <option value="500">500 Level</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Create a password" required minlength="6">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                        </div>

                        <button type="submit" class="btn">Create Account</button>
                    </form>

                    <p class="toggle-text">
                        Already have an account? <a href="index.php" class="toggle-link">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>