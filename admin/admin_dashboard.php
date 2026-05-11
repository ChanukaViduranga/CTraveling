<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard</title>
    <link rel="shortcut icon" href="../assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css" />

    <style>
        body {
            background-image: url("../assets/images/BG 1.jpg");
            background-size: cover;
            background-position: unset;
            color: #333;
        }

        .dashboard {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            max-width: 90%;
            margin: 0px auto;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .dashboard h2 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .dashboard table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .dashboard th, .dashboard td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .dashboard th {
            background-color: #f4f4f4;
            font-weight: 600;
        }

        .dashboard td {
            font-size: 1rem;
        }

        .btn {
            margin: 5px;
        }

        .navbar-brand img {
            width: 70px;
            height: auto;
        }

        .navbar h1 {
            color: white;
            margin-left: 10px;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>

<header class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="index.html">
            <img src="../assets/images/LOGO 3.png" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1>Admin Dashboard</h1>
    </nav>
</header><br><br><br><br><br><br>

<div class="dashboard">
    <h2>Welcome, Admin</h2>

    <h3>Recent Bookings</h3>
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer Name</th>
                <th>Destination</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Example booking data -->
            <tr>
                <td>001</td>
                <td>John Doe</td>
                <td>Colombo</td>
                <td>2024-09-07</td>
                <td>Confirmed</td>
                <td>
                    <button class="btn btn-primary">View</button>
                    <button class="btn btn-success">Approve</button>
                    <button class="btn btn-danger">Cancel</button>
                </td>
            </tr>
            <tr>
                <td>002</td>
                <td>Jane Smith</td>
                <td>Kandy</td>
                <td>2024-09-06</td>
                <td>Pending</td>
                <td>
                    <button class="btn btn-primary">View</button>
                    <button class="btn btn-success">Approve</button>
                    <button class="btn btn-danger">Cancel</button>
                </td>
            </tr>
        </tbody>
    </table>

    <h3>Admin Tools</h3>
    <div>
        <!--a href="user_management.php"><button class="btn btn-primary">Manage Users</button-->
        <a href="admin_booking.php"><button class="btn btn-secondary">Manage Bookings</button></a>
        <!--button class="btn btn-warning">View Reports</button-->
        <a href="admin_register.php"><button class="btn btn-danger">Logout</button></a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
