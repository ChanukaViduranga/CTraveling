<?php
session_start();
include_once("db_conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assume user is logged in and user ID is stored in session
    $user_id = $_SESSION['user_id'];
    $booking_id = $_POST['booking_id'];
    $quantity = $_POST['quantity'];

    // Database connection
    $conn = mysqli_connect($server, $user, $password, $db_name);

    if (!$conn) {
        die("Database Error: " . mysqli_connect_error());
    }

    // Check if item already exists in cart
    $checkSql = "SELECT * FROM cart WHERE user_id = '$user_id' AND booking_id = '$booking_id'";
    $result = $conn->query($checkSql);

    if ($result->num_rows > 0) {
        // Update quantity if item already exists
        $updateSql = "UPDATE cart SET quantity = quantity + '$quantity' WHERE user_id = '$user_id' AND booking_id = '$booking_id'";
        if ($conn->query($updateSql) === TRUE) {
            echo "Cart updated successfully.";
        } else {
            echo "Error updating cart: " . $conn->error;
        }
    } else {
        // Insert new item if it doesn't exist
        $insertSql = "INSERT INTO cart (user_id, booking_id, quantity) VALUES ('$user_id', '$booking_id', '$quantity')";
        if ($conn->query($insertSql) === TRUE) {
            echo "Item added to cart.";
        } else {
            echo "Error adding to cart: " . $conn->error;
        }
    }

    // Close the connection
    $conn->close();
}
?>
