<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient'){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        .dashboard {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
            text-align: center;
        }
        .dashboard a {
            display: block;
            margin: 15px 0;
            padding: 10px;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .dashboard a:hover {
            background: #0b7dda;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <h1>Welcome, Patient</h1>
    <p>Select an action below:</p>

    <a href="book_appointment.php">Book Appointment</a>
    <a href="view_reports.php">View Reports</a>
    <a href="../logout.php">Logout</a>
</div>
</body>
</html>
