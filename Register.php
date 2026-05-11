<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register & Login</title>
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: color 255.255em 0.255em 0 0.2em;
            ;
            margin: 0;
            padding: 0;
            background: url('../CTraveling/assets/images/login_1.jpg');
            background-size: cover;
            position: relative;
        }

        .navbar {
            margin-bottom: 0;
        }

        .container {
            max-width: 420px;
            justify-content: center;
            margin: 0px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(151, 133, 133, 0.1);
            background: transparent;
            color: #f5f5f5;
        }

        .toggle-btn {
            cursor: pointer;
            color: blue;
            text-decoration: underline;

        }

        .hidden {
            display: none;
        }

        .container h1 {
            color: #ffffff;
            font-size: 36px;
            text-align: center;
        }

        .container .input-box {
            width: 100%;
            height: 50%;
            background-color: transparent;
            margin: 30px 0;
        }


        .input-box input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            border: 5px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;

        }

        .input-box input::placeholder {
            color: #000000;

        }

        .input-box i {
            position:absolute;
            right: 25%;
            top: 20.4%;
            transform: translate(-70%);
            font-size: 20px;
            
        }
    </style>
</head>

<body>

    <!--header class="continer-fluid ">

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <a class="navbar-brand" href="index.html">
                <img src="assets/images/LOGO 3.png" width="100" height="100" alt="">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.html">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="packages.html">Packages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.html">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="blog.html">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact_us.html">Contact US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.html">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Register.html">Register</a>
                    </li>

                </ul>
            </div>
        </nav>
    </header--><br><br>

    <div class="container">

        <!-- Registration Form -->
        <div id="registerForm" class="register-container">
            <h1>Register</h1>
            <form action="Register.php" method="POST">
                <div class="input-box">
                    <input type="text" name="first_name" placeholder="  First Name" required>
                    <div class="icon-container">
                        <!--i class='bx bxs-user'></i-->
                        <i class=''></i>
                    </div>
                </div>
                <div class="input-box">
                    <input type="text" name="last_name" placeholder="  Last Name" required>
                    <div class="icon-container">
                        <!--i class='bx bxs-user'></i-->
                        <i class=''></i>
                    </div>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="  Email" required>
                    <div class="icon-container">
                        <!--i class='bx bxs-envelope'></i-->
                    </div>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="  Password" required>
                    <div class="icon-container">
                        <i class=''></i-->
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
                <p>Already have an account? <span class="toggle-btn" onclick="toggleForms()">Login here</span></p>
            </form>
        </div>

        <!-- Login Form -->
        <!--div id="loginForm">
            <h1>Login</h1>
            <form action="login.php" method="POST">
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div><br>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div><br>
                <div class="remember-forgot">
                    <label><input type="checkbox" name="remember"> Remember Me</label>
                    <a href="#">Forgot Password</a>
                </div>
                <button type="submit" class="btn btn-primary">Login</button><br>
                <p>Don't have an account? <span class="toggle-btn" onclick="toggleForms()">Register here</span></p>
            </form>
        </div-->


    </div>

    <!-- JavaScript to toggle forms -->
    <!--script>
        function toggleForms() {
            var loginForm = document.getElementById('loginForm');
            var registerForm = document.getElementById('registerForm');
            if (loginForm.classList.contains('hidden')) {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
            }
        }
    </script-->

    <?php

// Include database connection file
include_once("db_conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form inputs are set
    if (isset($_POST["first_name"]) && isset($_POST["last_name"]) && isset($_POST["email"]) && isset($_POST["password"])) {
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        // Use the Connection function to connect to the database
        $conn = Connection();

        // Sanitize inputs to prevent SQL injection
        $first_name = mysqli_real_escape_string($conn, $first_name);
        $last_name = mysqli_real_escape_string($conn, $last_name);
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);

        // Hash the password before storing it in the database for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL statement with placeholders
        $insertSql = "INSERT INTO user_table (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";

        // Prepare statement
        $stmt = $conn->prepare($insertSql);
        if ($stmt) {
            // Bind parameters
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);

            // Execute the statement
            if ($stmt->execute()) {
                // Display a success message and redirect using JavaScript
                echo "<script>
                        alert('Registration is successful');
                        window.location.href = 'index.html'; // Redirect to welcome.php or any other page
                      </script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "Error: " . $conn->error;
        }

        // Close the connection
        $conn->close();
    } else {
        echo "All form fields are required.";
    }
}

?>



    <!-- Optional JavaScript for Bootstrap -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>