<?php
session_start();

// Include the database connection
include(__DIR__ . '/db_conn.php'); // Make sure this file exists and the path is correct

// Initialize the $conn variable by calling the Connection() function
$conn = Connection(); 

// Check if already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['submit'])) {
    // Escape inputs using the $conn variable (from db_conn.php)
    $username = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Prepare and execute the query
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE email = ?");
    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $row["password"])) {
            $_SESSION['email'] = $row['email'];
            $_SESSION['loggedin'] = true;

            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo '<script>alert("Login failed. Invalid password."); window.location.href = "admin_login.php";</script>';
        }
    } else {
        echo '<script>alert("Login failed. Invalid email."); window.location.href = "admin_login.php";</script>';
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
