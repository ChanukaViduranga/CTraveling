<?php

function Connection() {
    $server = "localhost"; // server
    $user = "root"; // database user
    $password = ""; // database password
    $db_name = "serverside"; // database name
    
    // Create a database connection
    $conn = new mysqli($server, $user, $password, $db_name);

    if ($conn->connect_error) {
        die("Database Error: " . $conn->connect_error);
    } else {
        return $conn;
    }
}




?>
