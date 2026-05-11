<?php
session_start();

// Include the database connection
include(__DIR__ . '/db_conn.php');

// Initialize the $conn variable
$conn = Connection();

// Check if the user is logged in as an admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Get the booking ID from the URL
if (isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);

    // Fetch the booking data
    $query = "SELECT * FROM booking WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Handle form submission for editing the booking
        $name = $_POST['name'];
        $destination = $_POST['destination'];
        $travel_date = $_POST['travel_date'];
        $return_date = $_POST['return_date'];
        $number_of_guests = $_POST['number_of_guests'];

        $update_query = "UPDATE booking SET name = ?, destination = ?, travel_date = ?, return_date = ?, number_of_guests = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ssssii", $name, $destination, $travel_date, $return_date, $number_of_guests, $booking_id);

        if ($update_stmt->execute()) {
            header("Location: admin_dashboard.php");
            exit();
        } else {
            die('Failed to update booking: ' . $conn->error);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>
        <form method="POST">
            <div class="form-group">
                <label for="name">Customer Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($booking['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="destination">Destination</label>
                <input type="text" class="form-control" id="destination" name="destination" value="<?php echo htmlspecialchars($booking['destination']); ?>" required>
            </div>
            <div class="form-group">
                <label for="travel_date">Booking Date</label>
                <input type="date" class="form-control" id="travel_date" name="travel_date" value="<?php echo htmlspecialchars($booking['travel_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="return_date">Return Date</label>
                <input type="date" class="form-control" id="return_date" name="return_date" value="<?php echo htmlspecialchars($booking['return_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="number_of_guests">Number Of Guests</label>
                <input type="number" class="form-control" id="number_of_guests" name="number_of_guests" value="<?php echo htmlspecialchars($booking['number_of_guests']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Booking</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
