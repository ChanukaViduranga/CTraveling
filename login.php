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
            background: color 255.255em 0.255em 0 0.1em;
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
            border: 1px solid #fffcfc;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(252, 251, 251, 0.1);
            background: rgba(0, 0, 0, 0.1);
            color: #fcfcfc;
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
            margin: 20px 0;
        }


        .input-box input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            border: 5px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;

        }

        .input-box input::placeholder {
            color: #ffffff;

        }

        .input-box i {
            position: absolute;
            right: 60px;
            top: 60%;
            transform: translate(-50%);
            font-size: 20px;
        }
    </style>
</head>

<body>
<br><br><br>

    <div class="container">
        <!-- Login Form -->
        <div id="loginForm">
            <h1>Login</h1>
            <form action="login.php" method="POST">
                <div class="input-box">
                    <input type="text" name="username" placeholder="  Username" required>
                    <i class=''></i>
                </div><br>
                <div class="input-box">
                    <input type="password" name="password" placeholder="  Password" required>
                    <i class=''></i>
                </div><br>
                <div class="remember-forgot">
                    <label><input type="checkbox" name="remember"> Remember Me</label>
                    <a href="#">Forgot Password</a>
                </div>
                <a href="index.html" button type="submit" class="btn btn-primary">Login</button><br></a>

                <p><a href="Register.php">Don't have an account? <a href="Register.php"><span class="toggle-btn"
                        onclick="toggleForms()">Register here</span></p></a>
            </form>
        </div>

        
    </div>

    <!-- JavaScript to toggle forms -->
    

    <?php

    //include database connection
    include_once("db_conn.php");
    
    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["name"];
        $email = $_POST["email"];
        $destination = $_POST["destination"];
        $travel_date = $_POST["travel_date"];
        $return_date = $_POST["return_date"];
        $number_of_guests = $_POST["number_of_guests"];
    
        // Get the database connection
        $conn = Connection();
    
        // Prepare and execute the database insertion using prepared statements
        $insertSql = "INSERT INTO booking (name, email, destination, travel_date, return_date, number_of_guests) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("sssssi", $name, $email, $destination, $travel_date, $return_date, $number_of_guests);
    
        if ($stmt->execute()) {
            echo "Booking successfully added.";
        } else {
            echo "Error: " . $stmt->error;
        }
    
        // Close the statement and connection
        $stmt->close();
        $conn->close();
    }
    
    ?>

    <!-- Optional JavaScript for Bootstrap -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>