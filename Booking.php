<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CTraveling</title>
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />

    <style>
        body {
            background-image: url("assets/images/BG 1.jpg");
            background-size: cover;
            background-position: unset;
            align-items: center;
        }
        .booking-form {
            background-color: rgba(255, 255, 255, 0.6);
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            width: 80%;
            margin: 0 auto;
        }
        .booking-form button:hover {
            background-color: rgb(0, 0, 0);
        }
    </style>
</head>

<body>

    <header class="container-fluid">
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
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about_us.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="packages.html">Packages</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.html">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_us.html">Contact US</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="Register.php">Register</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <br><br><br><br><br><br>

    <div class="booking-form">
        <h2><center>Booking Form</center></h2><br><br> 
        <form action="Booking.php" method="POST">
            <!-- Hidden field to store the booking_id -->
            <input type="hidden" name="booking_id" value="<?php echo isset($booking_id) ? htmlspecialchars($booking_id) : ''; ?>">

            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required><br><br>

            <label for="email">Email:</label>
            <input type="text" name="email" id="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required><br><br>

            <label for="destination">Destination:</label>
            <input type="text" name="destination" id="destination" value="<?php echo isset($destination) ? htmlspecialchars($destination) : ''; ?>" required><br><br>
    
            <label for="travel_date">Travel Date:</label>
            <input type="date" name="travel_date" id="travel_date" value="<?php echo isset($travel_date) ? htmlspecialchars($travel_date) : ''; ?>" required><br><br>
    
            <label for="return_date">Return Date:</label>
            <input type="date" name="return_date" id="return_date" value="<?php echo isset($return_date) ? htmlspecialchars($return_date) : ''; ?>" required><br><br>
    
            <label for="number_of_guests">Number of Guests:</label>
            <input type="number" name="number_of_guests" id="number_of_guests" value="<?php echo isset($number_of_guests) ? htmlspecialchars($number_of_guests) : ''; ?>" required><br><br>
    
            <button type="submit"><?php echo isset($booking_id) ? 'Update Booking' : 'Book Now'; ?></button>
        </form>
    </div>

    <?php
    // Include database connection
    include_once("db_conn.php");

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $booking_id = $_POST["booking_id"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        $destination = $_POST["destination"];
        $travel_date = $_POST["travel_date"];
        $return_date = $_POST["return_date"];
        $number_of_guests = $_POST["number_of_guests"];

        // Convert dates to DateTime objects
        $travelDateObj = new DateTime($travel_date);
        $returnDateObj = new DateTime($return_date);
        $currentDateObj = new DateTime(); // Today's date

        // Validate that travel date is not in the past
        if ($travelDateObj < $currentDateObj) {
            echo "Travel date cannot be in the past.";
            exit;
        }

        // Validate that return date is after travel date
        if ($returnDateObj <= $travelDateObj) {
            echo "Return date must be after the travel date.";
            exit;
        }

        // Get the database connection
        $conn = Connection();

        if (empty($booking_id)) {
            // Insert new booking
            $insertSql = "INSERT INTO booking (name, email, destination, travel_date, return_date, number_of_guests) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insertSql);
            $stmt->bind_param("sssssi", $name, $email, $destination, $travel_date, $return_date, $number_of_guests);
            $message = $stmt->execute() ? "Booking successfully added." : "Error: " . $stmt->error;
        } else {
            // Update existing booking
            $updateSql = "UPDATE booking SET name = ?, email = ?, destination = ?, travel_date = ?, return_date = ?, number_of_guests = ? WHERE booking_id = ?";
            $stmt = $conn->prepare($updateSql);
            $stmt->bind_param("ssssssi", $name, $email, $destination, $travel_date, $return_date, $number_of_guests, $booking_id);
            $message = $stmt->execute() ? "Booking successfully updated." : "Error: " . $stmt->error;
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();

        echo $message;
    }
    ?>

</body>
</html>
