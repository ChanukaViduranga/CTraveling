<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: admin_dashboard.php");
    exit();
}

// Include database configuration
include(__DIR__ . '/db_conn.php');

// Initialize the database connection
$conn = Connection();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = $_POST['user'];
    $email = $_POST['email'];
    $password = $_POST['pass'];
    $confirmPassword = $_POST['cpass'];

    // Validate passwords
    if ($password !== $confirmPassword) {
        echo '<script>
                alert("Passwords do not match.");
                window.location.href = "admin_register.php";
              </script>';
        exit();
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Check if username or email already exists
    $count_user = 0;
    $count_email = 0;

    // Check if username exists
    if ($stmt = $conn->prepare("SELECT COUNT(*) FROM admin_users WHERE username = ?")) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($count_user);
        $stmt->fetch();
        $stmt->close();
    } else {
        die('Error preparing statement: ' . $conn->error);
    }

    // Check if email exists
    if ($stmt = $conn->prepare("SELECT COUNT(*) FROM admin_users WHERE email = ?")) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($count_email);
        $stmt->fetch();
        $stmt->close();
    } else {
        die('Error preparing statement: ' . $conn->error);
    }

    // Check for errors and insert data if no errors
    if ($count_user > 0) {
        echo '<script>
                alert("Username already exists!!");
                window.location.href = "admin_dashboard.php";
              </script>';
    } elseif ($count_email > 0) {
        echo '<script>
                alert("Email already exists!!");
                window.location.href = "admin_dashboard.php";
              </script>';
    } else {
        // Prepare and execute the insert query
        if ($stmt = $conn->prepare("INSERT INTO admin_users (username, email, password) VALUES (?, ?, ?)")) {
            $stmt->bind_param("sss", $username, $email, $hashedPassword);

            if ($stmt->execute()) {
                echo '<script>
                        alert("Registration successful.");
                        window.location.href = "admin_dashboard.php";
                      </script>';
            } else {
                echo 'Error inserting data: ' . $stmt->error;
            }

            // Close statement
            $stmt->close();
        } else {
            echo 'Error preparing statement: ' . $conn->error;
        }
    }

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<!--form class="d-flex">
        <a class="btn btn-outline-danger mx-2" href="logout.php">Logout</a>
</form-->
<div id="form">
        <h1 id="heading">Admin Signup</h1>
        <form name="form" action="admin_register.php" method="POST">
            <label>Enter Username: </label>
            <input type="text" id="user" name="user" required><br><br>
            <label>Enter Email: </label>
            <input type="email" id="email" name="email" required><br><br>
            <label>Create Password: </label>
            <input type="password" id="pass" name="pass" required><br><br>
            <label>Retype Password: </label>
            <input type="password" id="cpass" name="cpass" required><br><br>
            <input type="submit" id="btn" value="SignUp" name="submit"/>
        </form>
        <p class="mt-3 text-center">Already have an account? <a href="admin_login.php">Login here</a></p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>