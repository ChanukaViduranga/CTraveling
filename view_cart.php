<?php
session_start();
include_once("db_conn.php");

// Assume user is logged in and user ID is stored in session
$user_id = $_SESSION['user_id'];

// Database connection
$conn = mysqli_connect($server, $user, $password, $db_name);

if (!$conn) {
    die("Database Error: " . mysqli_connect_error());
}

$sql = "SELECT bookings.title, cart.quantity, (bookings.price * cart.quantity) AS total_price 
        FROM cart 
        INNER JOIN bookings ON cart.booking_id = bookings.id 
        WHERE cart.user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Title</th>
                <th>Quantity</th>
                <th>Total Price</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['title'] . "</td>
                <td>" . $row['quantity'] . "</td>
                <td>" . $row['total_price'] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Your cart is empty.";
}

// Close the connection
$conn->close();
?>
