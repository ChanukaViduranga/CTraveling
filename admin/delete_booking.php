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
    
    // Delete the booking from the database
    $query = "DELETE FROM booking WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        // Redirect to the admin bookings page
        header("Location: admin_dashboard.php");
        exit();
    } else {
        die('Failed to delete booking: ' . $conn->error);
    }
} else {
    // If the booking ID is not set, redirect back to the bookings page
    header("Location: admin_dashboard.php");
    exit();
}
?>
